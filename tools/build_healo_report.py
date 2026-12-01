from __future__ import annotations

import re
from datetime import datetime
from pathlib import Path

from PIL import Image
from docx import Document
from docx.enum.section import WD_ORIENT, WD_SECTION
from docx.enum.style import WD_STYLE_TYPE
from docx.enum.table import WD_CELL_VERTICAL_ALIGNMENT, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_BREAK
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches, Pt, RGBColor


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "docs" / "reports" / "Laporan_Proyek_HEALO.docx"
BACKLOG_PATH = ROOT / "docs" / "as-built" / "02-backlog-mapping" / "product-backlog-to-use-case-mapping.md"
UC_DIR = ROOT / "docs" / "as-built" / "03-use-case-descriptions"
UC_DIAGRAM_DIR = ROOT / "docs" / "as-built" / "04-use-case-diagrams" / "rendered"
CLASS_DIAGRAM_DIR = ROOT / "docs" / "as-built" / "05-class-diagrams" / "rendered"

NAVY = "1F4E78"
PALE_BLUE = "F4F8FC"
LIGHT_BLUE = "D9EAF7"
LIGHT_GRAY = "D9D9D9"
DARK_GRAY = "404040"
WHITE = "FFFFFF"


def clean_text(value: str) -> str:
    value = value.strip()
    value = re.sub(r"\[([^\]]+)\]\(([^)]+)\)", r"\1", value)
    value = value.replace("**", "").replace("`", "")
    value = value.replace("—", "-").replace("–", "-").replace("±", "+/-")
    value = value.replace("“", '"').replace("”", '"').replace("’", "'")
    value = re.sub(r"\s+", " ", value)
    return value.strip()


def set_run_font(run, name: str = "Arial", size: float | None = None, bold: bool | None = None,
                 italic: bool | None = None, color: str | None = None):
    run.font.name = name
    run._element.get_or_add_rPr().rFonts.set(qn("w:ascii"), name)
    run._element.get_or_add_rPr().rFonts.set(qn("w:hAnsi"), name)
    if size is not None:
        run.font.size = Pt(size)
    if bold is not None:
        run.bold = bold
    if italic is not None:
        run.italic = italic
    if color is not None:
        run.font.color.rgb = RGBColor.from_string(color)


def set_cell_shading(cell, fill: str):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = tc_pr.find(qn("w:shd"))
    if shd is None:
        shd = OxmlElement("w:shd")
        tc_pr.append(shd)
    shd.set(qn("w:fill"), fill)


def set_cell_margins(cell, top=80, start=90, bottom=80, end=90):
    tc = cell._tc
    tc_pr = tc.get_or_add_tcPr()
    tc_mar = tc_pr.first_child_found_in("w:tcMar")
    if tc_mar is None:
        tc_mar = OxmlElement("w:tcMar")
        tc_pr.append(tc_mar)
    for margin, value in (("top", top), ("start", start), ("bottom", bottom), ("end", end)):
        node = tc_mar.find(qn(f"w:{margin}"))
        if node is None:
            node = OxmlElement(f"w:{margin}")
            tc_mar.append(node)
        node.set(qn("w:w"), str(value))
        node.set(qn("w:type"), "dxa")


def set_cell_width(cell, width_in: float):
    tc_pr = cell._tc.get_or_add_tcPr()
    tc_w = tc_pr.find(qn("w:tcW"))
    if tc_w is None:
        tc_w = OxmlElement("w:tcW")
        tc_pr.append(tc_w)
    tc_w.set(qn("w:w"), str(int(width_in * 1440)))
    tc_w.set(qn("w:type"), "dxa")


def set_table_borders(table, color: str = LIGHT_GRAY, size: str = "6"):
    tbl_pr = table._tbl.tblPr
    borders = tbl_pr.find(qn("w:tblBorders"))
    if borders is None:
        borders = OxmlElement("w:tblBorders")
        tbl_pr.append(borders)
    for edge in ("top", "left", "bottom", "right", "insideH", "insideV"):
        tag = f"w:{edge}"
        node = borders.find(qn(tag))
        if node is None:
            node = OxmlElement(tag)
            borders.append(node)
        node.set(qn("w:val"), "single")
        node.set(qn("w:sz"), size)
        node.set(qn("w:space"), "0")
        node.set(qn("w:color"), color)


def repeat_table_header(row):
    tr_pr = row._tr.get_or_add_trPr()
    tbl_header = OxmlElement("w:tblHeader")
    tbl_header.set(qn("w:val"), "true")
    tr_pr.append(tbl_header)


def set_repeat_table_header_and_cant_split(row, cant_split: bool = False):
    repeat_table_header(row)
    if cant_split:
        tr_pr = row._tr.get_or_add_trPr()
        tr_pr.append(OxmlElement("w:cantSplit"))


def add_table(doc: Document, headers: list[str], rows: list[list[str]], widths: list[float],
              font_size: float = 8.5, center_cols: set[int] | None = None,
              header_fill: str = NAVY):
    center_cols = center_cols or set()
    table = doc.add_table(rows=1, cols=len(headers))
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = False
    set_table_borders(table)
    header = table.rows[0]
    set_repeat_table_header_and_cant_split(header, cant_split=True)
    for idx, text in enumerate(headers):
        cell = header.cells[idx]
        set_cell_width(cell, widths[idx])
        set_cell_margins(cell, top=95, bottom=95)
        set_cell_shading(cell, header_fill)
        cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
        p = cell.paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_after = Pt(0)
        run = p.add_run(clean_text(text))
        set_run_font(run, size=font_size, bold=True, color=WHITE)
    for row_idx, row_data in enumerate(rows):
        row = table.add_row()
        fill = PALE_BLUE if row_idx % 2 else WHITE
        for col_idx, value in enumerate(row_data):
            cell = row.cells[col_idx]
            set_cell_width(cell, widths[col_idx])
            set_cell_margins(cell)
            set_cell_shading(cell, fill)
            cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
            p = cell.paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER if col_idx in center_cols else WD_ALIGN_PARAGRAPH.LEFT
            p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.05
            run = p.add_run(clean_text(str(value)))
            set_run_font(run, size=font_size, color="000000")
    spacer = doc.add_paragraph()
    spacer.paragraph_format.space_after = Pt(2)
    return table


def add_key_value_table(doc: Document, rows: list[tuple[str, str]], key_width=1.8, value_width=5.0,
                        font_size=9.0):
    return add_table(
        doc,
        ["Elemen", "Uraian"],
        [[k, v] for k, v in rows],
        [key_width, value_width],
        font_size=font_size,
        center_cols={0},
    )


def add_paragraph(doc: Document, text: str = "", *, bold_lead: str | None = None,
                  style: str | None = None, alignment=None, space_after=5, keep_with_next=False):
    p = doc.add_paragraph(style=style)
    if alignment is not None:
        p.alignment = alignment
    p.paragraph_format.space_after = Pt(space_after)
    p.paragraph_format.keep_with_next = keep_with_next
    if bold_lead and text.startswith(bold_lead):
        lead = p.add_run(bold_lead)
        set_run_font(lead, bold=True)
        tail = p.add_run(clean_text(text[len(bold_lead):]))
        set_run_font(tail)
    else:
        run = p.add_run(clean_text(text))
        set_run_font(run)
    return p


def add_bullet(doc: Document, text: str, level: int = 0):
    style = "List Bullet" if level == 0 else "List Bullet 2"
    p = doc.add_paragraph(style=style)
    p.paragraph_format.space_after = Pt(2)
    p.paragraph_format.line_spacing = 1.08
    run = p.add_run(clean_text(text))
    set_run_font(run, size=10.0)
    return p


def add_numbered(doc: Document, text: str):
    p = doc.add_paragraph(style="List Number")
    p.paragraph_format.space_after = Pt(2)
    p.paragraph_format.line_spacing = 1.08
    run = p.add_run(clean_text(text))
    set_run_font(run, size=10.0)
    return p


def add_field(paragraph, instruction: str, display: str = ""):
    run = paragraph.add_run()
    begin = OxmlElement("w:fldChar")
    begin.set(qn("w:fldCharType"), "begin")
    instr = OxmlElement("w:instrText")
    instr.set(qn("xml:space"), "preserve")
    instr.text = instruction
    separate = OxmlElement("w:fldChar")
    separate.set(qn("w:fldCharType"), "separate")
    text = OxmlElement("w:t")
    text.text = display
    end = OxmlElement("w:fldChar")
    end.set(qn("w:fldCharType"), "end")
    run._r.extend([begin, instr, separate, text, end])
    return run


def add_page_number(paragraph):
    paragraph.alignment = WD_ALIGN_PARAGRAPH.CENTER
    add_field(paragraph, "PAGE", "1")


def configure_section(section, orientation: str = "portrait", first_page_different: bool = False):
    if orientation == "landscape":
        section.orientation = WD_ORIENT.LANDSCAPE
        section.page_width = Inches(11)
        section.page_height = Inches(8.5)
        section.top_margin = Inches(0.55)
        section.bottom_margin = Inches(0.55)
        section.left_margin = Inches(0.55)
        section.right_margin = Inches(0.55)
    else:
        section.orientation = WD_ORIENT.PORTRAIT
        section.page_width = Inches(8.5)
        section.page_height = Inches(11)
        section.top_margin = Inches(0.7)
        section.bottom_margin = Inches(0.65)
        section.left_margin = Inches(0.75)
        section.right_margin = Inches(0.75)
    section.header_distance = Inches(0.3)
    section.footer_distance = Inches(0.3)
    section.different_first_page_header_footer = first_page_different


def set_headers_footers(doc: Document):
    for idx, section in enumerate(doc.sections):
        section.header.is_linked_to_previous = idx != 0
        section.footer.is_linked_to_previous = idx != 0
    first = doc.sections[0]
    first.different_first_page_header_footer = True
    header = first.header
    p = header.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    p.paragraph_format.space_after = Pt(0)
    run = p.add_run("Laporan Proyek HEALO")
    set_run_font(run, size=8.0, color="666666")
    footer = first.footer
    fp = footer.paragraphs[0]
    add_page_number(fp)
    for run in fp.runs:
        set_run_font(run, size=8.0, color="666666")
    first.first_page_header.paragraphs[0].text = ""
    first.first_page_footer.paragraphs[0].text = ""


def set_image_alt_text(inline_shape, title: str, description: str):
    doc_pr = inline_shape._inline.docPr
    doc_pr.set("title", title)
    doc_pr.set("descr", description)


def add_image(doc: Document, path: Path, max_width: float, max_height: float,
              title: str, description: str):
    with Image.open(path) as img:
        width_px, height_px = img.size
    scale = min(max_width / width_px, max_height / height_px)
    width_in = width_px * scale
    height_in = height_px * scale
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_after = Pt(4)
    shape = p.add_run().add_picture(str(path), width=Inches(width_in), height=Inches(height_in))
    set_image_alt_text(shape, title, description)
    return shape


def parse_markdown_tables(path: Path):
    lines = path.read_text(encoding="utf-8").splitlines()
    current_h2 = ""
    tables = []
    i = 0
    while i < len(lines):
        line = lines[i]
        if line.startswith("## "):
            current_h2 = clean_text(line[3:])
        if line.startswith("|") and i + 1 < len(lines) and re.match(r"^\|(?:\s*:?-+:?\s*\|)+$", lines[i + 1]):
            headers = [clean_text(cell) for cell in line.strip("|").split("|")]
            i += 2
            rows = []
            while i < len(lines) and lines[i].startswith("|"):
                cells = [clean_text(cell) for cell in lines[i].strip("|").split("|")]
                if len(cells) == len(headers):
                    rows.append(dict(zip(headers, cells)))
                i += 1
            tables.append((current_h2, headers, rows))
            continue
        i += 1
    return tables


def parse_backlog():
    records = []
    for section, _headers, rows in parse_markdown_tables(BACKLOG_PATH):
        for row in rows:
            backlog_id = row.get("Backlog ID", "")
            if backlog_id.startswith(("RB-", "PB-", "NF-")):
                row["Section"] = section
                records.append(row)
    return records


def parse_use_cases():
    domains = []
    use_case_map = {}
    for path in sorted(UC_DIR.glob("0[1-6]-*.md")):
        text = path.read_text(encoding="utf-8")
        title_match = re.search(r"^# (.+)$", text, re.MULTILINE)
        domain_title = clean_text(title_match.group(1)) if title_match else path.stem
        parts = re.split(r"(?m)(?=^## UC-[A-Z]+-[0-9]{2} - |^## UC-[A-Z]+-[0-9]{2} — )", text)
        use_cases = []
        for part in parts:
            heading = re.match(r"^## (UC-[A-Z]+-[0-9]{2})\s+[—-]\s+(.+)$", part, re.MULTILINE)
            if not heading:
                continue
            uc_id = heading.group(1)
            name = clean_text(heading.group(2))
            table = {}
            for line in part.splitlines():
                if line.startswith("|") and not line.startswith("|---"):
                    cells = [clean_text(cell) for cell in line.strip("|").split("|")]
                    if len(cells) == 2 and cells[0] not in ("Elemen", "Field"):
                        table[cells[0]] = cells[1]
            flows = {}
            for flow_name, next_names in (
                ("Skenario Sukses Utama", ["Alur Alternatif"]),
                ("Alur Alternatif", ["Alur Pengecualian"]),
                ("Alur Pengecualian", []),
            ):
                start = re.search(rf"(?m)^### {re.escape(flow_name)}\s*$", part)
                if not start:
                    flows[flow_name] = []
                    continue
                tail = part[start.end():]
                end_positions = []
                for next_name in next_names:
                    next_match = re.search(rf"(?m)^### {re.escape(next_name)}\s*$", tail)
                    if next_match:
                        end_positions.append(next_match.start())
                chunk = tail[:min(end_positions)] if end_positions else tail
                items = []
                for line in chunk.splitlines():
                    line = line.strip()
                    if re.match(r"^\d+\.\s+", line):
                        items.append(re.sub(r"^\d+\.\s+", "", line))
                    elif re.match(r"^-\s+[AE]\d+\s+[—-]\s+", line):
                        items.append(re.sub(r"^-\s+", "", line))
                flows[flow_name] = [clean_text(item) for item in items]
            uc = {"id": uc_id, "name": name, "table": table, "flows": flows, "domain": domain_title}
            use_cases.append(uc)
            use_case_map[uc_id] = uc
        domains.append((domain_title, use_cases))
    return domains, use_case_map


def sprint_for(backlog_id: str) -> str:
    if backlog_id.startswith("PB-"):
        return "Roadmap"
    prefix = backlog_id.split("-")[1] if "-" in backlog_id else ""
    if prefix in {"PUB", "AUTH", "PREF", "ACC"}:
        return "Sprint 1"
    if prefix in {"DASH", "HPR", "BMI", "JRN"}:
        return "Sprint 2"
    if prefix in {"NUT", "MEAL", "FOOD", "MENU"}:
        return "Sprint 3"
    if prefix in {"AST", "SYM"}:
        return "Sprint 4"
    if prefix in {"INS", "GOAL"}:
        return "Sprint 5"
    if prefix == "PLAN":
        return "Sprint 6"
    return "Sprint 7"


def style_document(doc: Document):
    styles = doc.styles
    normal = styles["Normal"]
    normal.font.name = "Arial"
    normal._element.rPr.rFonts.set(qn("w:ascii"), "Arial")
    normal._element.rPr.rFonts.set(qn("w:hAnsi"), "Arial")
    normal.font.size = Pt(10.5)
    normal.font.color.rgb = RGBColor(0, 0, 0)
    normal.paragraph_format.space_after = Pt(5)
    normal.paragraph_format.line_spacing = 1.15

    title = styles["Title"]
    title.font.name = "Arial"
    title._element.rPr.rFonts.set(qn("w:ascii"), "Arial")
    title._element.rPr.rFonts.set(qn("w:hAnsi"), "Arial")
    title.font.size = Pt(22)
    title.font.bold = True
    title.font.color.rgb = RGBColor(0, 0, 0)
    title.paragraph_format.space_after = Pt(14)

    for style_name, size, before, after in (
        ("Heading 1", 16, 0, 10),
        ("Heading 2", 13, 14, 6),
        ("Heading 3", 11, 10, 4),
        ("Heading 4", 10, 7, 3),
    ):
        style = styles[style_name]
        style.font.name = "Arial"
        style._element.rPr.rFonts.set(qn("w:ascii"), "Arial")
        style._element.rPr.rFonts.set(qn("w:hAnsi"), "Arial")
        style.font.size = Pt(size)
        style.font.bold = True
        style.font.color.rgb = RGBColor(0, 0, 0)
        style.paragraph_format.space_before = Pt(before)
        style.paragraph_format.space_after = Pt(after)
        style.paragraph_format.keep_with_next = True
    styles["Heading 1"].paragraph_format.page_break_before = True

    caption = styles["Caption"]
    caption.font.name = "Arial"
    caption._element.rPr.rFonts.set(qn("w:ascii"), "Arial")
    caption._element.rPr.rFonts.set(qn("w:hAnsi"), "Arial")
    caption.font.size = Pt(9)
    caption.font.italic = True
    caption.font.color.rgb = RGBColor(0, 0, 0)
    caption.paragraph_format.space_before = Pt(2)
    caption.paragraph_format.space_after = Pt(8)

    if "Flow Heading" not in styles:
        flow = styles.add_style("Flow Heading", WD_STYLE_TYPE.PARAGRAPH)
    else:
        flow = styles["Flow Heading"]
    flow.base_style = styles["Heading 4"]
    flow.font.name = "Arial"
    flow._element.rPr.rFonts.set(qn("w:ascii"), "Arial")
    flow._element.rPr.rFonts.set(qn("w:hAnsi"), "Arial")
    flow.font.size = Pt(10)
    flow.font.bold = True
    flow.font.color.rgb = RGBColor(0, 0, 0)
    flow.paragraph_format.keep_with_next = True


def add_heading(doc: Document, text: str, level: int):
    p = doc.add_paragraph(style=f"Heading {level}")
    run = p.add_run(clean_text(text))
    set_run_font(run, size={1: 16, 2: 13, 3: 11, 4: 10}[level], bold=True, color="000000")
    return p


def add_flow_heading(doc: Document, text: str):
    p = doc.add_paragraph(style="Flow Heading")
    run = p.add_run(clean_text(text))
    set_run_font(run, size=10, bold=True, color="000000")
    return p


def new_section(doc: Document, orientation: str):
    section = doc.add_section(WD_SECTION.NEW_PAGE)
    configure_section(section, orientation)
    section.header.is_linked_to_previous = True
    section.footer.is_linked_to_previous = True
    return section


def build_report():
    backlog_records = parse_backlog()
    domains, use_case_map = parse_use_cases()
    confirmed = [r for r in backlog_records if r.get("Backlog ID", "").startswith("RB-")]
    planned = [r for r in backlog_records if r.get("Backlog ID", "").startswith("PB-")]

    doc = Document()
    configure_section(doc.sections[0], "portrait", first_page_different=True)
    style_document(doc)
    props = doc.core_properties
    props.title = "Laporan Proyek HEALO"
    props.subject = "Project charter, backlog, sprint planning, use case, dan class diagram"
    props.author = "HEALO Project Documentation"
    props.keywords = "HEALO, project charter, user story, product backlog, sprint planning, use case, class diagram"
    props.created = datetime(2026, 11, 3)
    props.modified = datetime(2026, 11, 3)

    # Cover
    for _ in range(5):
        doc.add_paragraph()
    p = doc.add_paragraph(style="Title")
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run("Laporan Proyek HEALO")
    set_run_font(run, size=22, bold=True, color="000000")
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_after = Pt(6)
    run = p.add_run("Project Charter User Story Product Backlog Sprint Planning Use Case dan Class Diagram")
    set_run_font(run, size=12, bold=True, color="000000")
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run("Baseline Dokumentasi As Built")
    set_run_font(run, size=10.5, color=DARK_GRAY)
    for _ in range(7):
        doc.add_paragraph()
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run("3 November 2026")
    set_run_font(run, size=10.5, color="000000")
    doc.add_page_break()

    # Opening
    add_heading(doc, "Ringkasan Laporan", 1)
    add_paragraph(
        doc,
        "Laporan ini menyatukan perencanaan dan analisis proyek HEALO dalam satu dokumen. "
        "Baseline as built mencakup 49 item backlog terkonfirmasi, 43 use case, 20 model Eloquent, "
        "38 service, tujuh use case diagram, dan tujuh class diagram. Fitur yang belum memiliki "
        "workflow lengkap dipisahkan sebagai backlog planned agar status implementasi tetap jelas.",
    )
    add_table(
        doc,
        ["Artefak", "Cakupan", "Status"],
        [
            ["Project Charter", "Tujuan, ruang lingkup, stakeholder, risiko, dan indikator keberhasilan", "Rekonstruksi as built"],
            ["User Story", "47 capability user facing dan dua kebutuhan sistem internal", "Terkonfirmasi"],
            ["Product Backlog", "49 backlog terkonfirmasi dan enam backlog planned", "Terkonsolidasi"],
            ["Sprint Planning", "Tujuh sprint berbasis urutan fase implementasi", "Rekonstruksi"],
            ["Use Case Description", "43 spesifikasi dengan alur sukses, alternatif, dan pengecualian", "Terkonfirmasi"],
            ["Use Case Diagram", "Satu overview dan enam diagram domain", "Terkonfirmasi"],
            ["Class Diagram", "Satu overview dan enam diagram domain atau service", "Terkonfirmasi"],
        ],
        [1.5, 4.4, 1.0],
        font_size=8.8,
        center_cols={2},
    )
    add_paragraph(
        doc,
        "HEALO adalah aplikasi pendamping kesehatan pribadi berbasis Laravel. Aplikasi menyediakan "
        "antarmuka Web, API v1, penyimpanan data kesehatan yang dibatasi kepada pemilik, fitur AI "
        "dengan pemeriksaan keselamatan, serta notifikasi persisten dan realtime.",
    )
    doc.add_page_break()

    # TOC
    add_heading(doc, "Daftar Isi", 1)
    p = doc.add_paragraph()
    add_field(p, 'TOC \\o "1-2" \\h \\z \\u', "Daftar isi diperbarui saat dokumen dibuka")
    doc.add_page_break()

    # Chapter I
    add_heading(doc, "BAB I Project Charter", 1)
    add_paragraph(
        doc,
        "Project charter ini menetapkan batas proyek HEALO berdasarkan implementasi yang dapat "
        "ditelusuri. Charter menjadi acuan untuk menilai apakah backlog, sprint, use case, dan "
        "diagram tetap berada dalam tujuan aplikasi pendamping kesehatan pribadi.",
    )
    add_heading(doc, "Identitas Proyek", 2)
    add_key_value_table(doc, [
        ("Nama proyek", "HEALO"),
        ("Jenis produk", "Aplikasi pendamping kesehatan pribadi standalone"),
        ("Arsitektur", "Modular monolith Laravel dengan Blade, Alpine, API v1 Sanctum, PostgreSQL ready, queue, dan realtime"),
        ("Aktor bisnis", "User dan Admin"),
        ("Baseline", "Implementasi dan dokumentasi as built per 26 Oktober 2026"),
        ("Status", "Fase 1 sampai Fase 7 terimplementasi; kemampuan administrasi lanjutan dan pelaporan tetap planned"),
    ])
    add_heading(doc, "Latar Belakang", 2)
    add_paragraph(
        doc,
        "Pengguna membutuhkan satu tempat untuk mencatat profil kesehatan, BMI, jurnal, nutrisi, "
        "catatan makan, goal, dan rencana kesehatan harian. HEALO menggabungkan fungsi tersebut "
        "dengan batas privasi yang ketat. Fitur AI dipakai untuk membantu interpretasi dan pencatatan, "
        "tetapi tidak menggantikan diagnosis atau keputusan klinis.",
    )
    add_heading(doc, "Tujuan Proyek", 2)
    for item in [
        "Menyediakan pencatatan kesehatan pribadi yang konsisten pada Web dan API.",
        "Menghasilkan kalkulasi, ringkasan, dan progres dari data aktual di sisi server.",
        "Menjaga data privat tetap owner scoped dan tidak dapat dibuka melalui role Admin.",
        "Menyediakan bantuan AI yang terstruktur, aman, dan memiliki fallback ketika provider gagal.",
        "Mendukung kebiasaan pengguna melalui health plan, goal, reminder, dan notifikasi persisten.",
    ]:
        add_bullet(doc, item)
    add_heading(doc, "Ruang Lingkup", 2)
    add_table(
        doc,
        ["Termasuk", "Tidak Termasuk pada Baseline"],
        [[
            "Autentikasi, akun, profil kesehatan, BMI, jurnal, nutrisi, meal, analisis foto makanan, menu sehat, Healbot, pemeriksaan gejala, insight, goal, health plan, notifikasi, dan dashboard Admin agregat.",
            "Integrasi rumah sakit, EHR atau EMR, BPJS, SATUSEHAT, wearable, pembayaran, diagnosis medis, manajemen user Admin penuh, CRUD menu Admin, telemetri AI, audit review UI, dan ekspor laporan.",
        ]],
        [3.45, 3.45],
        font_size=9.0,
    )
    add_heading(doc, "Pemangku Kepentingan", 2)
    add_table(
        doc,
        ["Pemangku Kepentingan", "Kepentingan", "Batas Kewenangan"],
        [
            ["User", "Mengelola data dan memperoleh informasi kesehatan pribadi", "Hanya data milik sendiri"],
            ["Admin", "Memantau statistik operasional agregat", "Tidak memiliki bypass data kesehatan privat"],
            ["Tim produk", "Menjaga backlog, prioritas, dan acceptance criteria", "Tidak mengubah batas medis tanpa review"],
            ["Tim pengembang", "Mengimplementasikan workflow, keamanan, dan pengujian", "Mengikuti service dan policy boundary"],
            ["Reviewer keamanan", "Memeriksa otorisasi, enkripsi, audit, rate limit, dan secret", "Tidak menyalin konten kesehatan ke log"],
        ],
        [1.4, 3.2, 2.3],
        font_size=8.8,
    )
    add_heading(doc, "Kriteria Keberhasilan", 2)
    for item in [
        "Seluruh 43 use case terkonfirmasi dapat ditelusuri ke route, service, model, policy, dan atau test.",
        "Operasi data privat menolak akses lintas pengguna dan tidak memberi bypass implisit kepada Admin.",
        "BMI, nutrisi, goal progress, dan health plan progress dihitung oleh backend dari source record.",
        "Kegagalan AI atau realtime tidak menghapus fungsi inti dan tidak menghasilkan status sukses palsu.",
        "Use case diagram dan class diagram konsisten dengan katalog serta struktur implementasi.",
    ]:
        add_bullet(doc, item)
    add_heading(doc, "Risiko dan Mitigasi", 2)
    add_table(
        doc,
        ["Risiko", "Dampak", "Mitigasi"],
        [
            ["Akses data lintas pengguna", "Pelanggaran privasi", "Owner scoped query, policy, Sanctum, dan pengujian otorisasi"],
            ["Output AI tidak aman", "Informasi medis menyesatkan", "Emergency detection, schema validation, medical safety, disclaimer, dan fallback"],
            ["Provider AI gagal", "Fitur bantuan tidak tersedia", "Adapter LocalDemo dan fungsi inti deterministik"],
            ["Queue atau Reverb berhenti", "Notifikasi realtime tertunda", "Database notification tetap menjadi sumber persisten"],
            ["Fitur planned dianggap selesai", "Dokumentasi menyesatkan", "Pemisahan status CONFIRMED, PLANNED, dan NOT FOUND"],
            ["Retensi foto terlalu lama", "Paparan data privat", "Private storage, expiry, no store response, dan cleanup terjadwal"],
        ],
        [1.8, 1.9, 3.2],
        font_size=8.5,
    )

    # Chapter II User Stories
    add_heading(doc, "BAB II User Story", 1)
    add_paragraph(
        doc,
        "User story direkonstruksi dari fitur dan workflow yang telah tersedia. Story dikelompokkan "
        "menurut epic agar hubungan antara kebutuhan pengguna dan use case mudah ditinjau.",
    )
    current_epic = None
    epic_rows = []
    user_story_records = [r for r in confirmed if r.get("Primary Actor", "") not in {"-", "—", ""}]
    for record in user_story_records + [{"Epic": "__END__"}]:
        epic = record.get("Epic", "")
        if current_epic is None:
            current_epic = epic
        if epic != current_epic:
            add_heading(doc, current_epic, 2)
            add_table(doc, ["ID", "User Story", "Use Case"], epic_rows, [1.05, 4.9, 0.95], font_size=8.6, center_cols={0, 2})
            epic_rows = []
            current_epic = epic
        if epic != "__END__":
            epic_rows.append([
                record.get("Backlog ID", ""),
                record.get("Feature / User Story", ""),
                record.get("Use Case ID", ""),
            ])
    add_heading(doc, "Kebutuhan Sistem Internal", 2)
    internal_rows = []
    for record in confirmed:
        if record.get("Primary Actor", "") in {"-", "—", ""}:
            internal_rows.append([
                record.get("Backlog ID", ""),
                record.get("Feature / User Story", ""),
                record.get("Business Goal", ""),
            ])
    add_table(doc, ["ID", "Kebutuhan", "Tujuan"], internal_rows, [1.05, 3.6, 2.25], font_size=8.7, center_cols={0})

    # Chapter III Product Backlog landscape
    new_section(doc, "landscape")
    add_heading(doc, "BAB III Product Backlog", 1)
    add_paragraph(
        doc,
        "Product backlog menggabungkan item terkonfirmasi dan item planned. Kolom sprint menunjukkan "
        "urutan implementasi yang direkonstruksi dari fase delivery, bukan tanggal kalender.",
    )
    backlog_rows = []
    for index, record in enumerate(confirmed + planned, start=1):
        uc_ids = re.findall(r"UC-[A-Z]+-[0-9]{2}", record.get("Use Case ID", ""))
        criterion = ""
        if uc_ids and uc_ids[0] in use_case_map:
            criterion = use_case_map[uc_ids[0]]["table"].get("Pascakondisi", "")
        if not criterion:
            criterion = record.get("Gap / Notes", "") or record.get("Business Goal", "")
        backlog_rows.append([
            str(index),
            record.get("Backlog ID", ""),
            record.get("Feature / User Story", ""),
            criterion,
            record.get("Use Case ID", "-"),
            sprint_for(record.get("Backlog ID", "")),
            record.get("Implementation Status", ""),
        ])
    add_table(
        doc,
        ["No", "ID", "Backlog atau User Story", "Kriteria Selesai", "Use Case", "Rencana", "Status"],
        backlog_rows,
        [0.35, 0.85, 3.05, 3.25, 0.85, 0.7, 0.75],
        font_size=7.2,
        center_cols={0, 1, 4, 5, 6},
    )

    # Chapter IV portrait
    new_section(doc, "portrait")
    add_heading(doc, "BAB IV Sprint Planning", 1)
    add_paragraph(
        doc,
        "Sprint planning disusun sebagai tujuh iterasi berbasis hasil. Setiap sprint memiliki tujuan, "
        "cakupan backlog, dependency, dan definition of done. Tanggal serta kapasitas tim tidak "
        "ditetapkan dalam baseline ini.",
    )
    sprint_definitions = [
        ("Sprint 1 Fondasi Platform", "Menyediakan akses aman, akun, role, lokalisasi, dan fondasi audit.", {"PUB", "AUTH", "PREF", "ACC"}, "Akun dapat dibuat, diverifikasi, digunakan login atau logout, diperbarui, dan dihapus dengan kontrol keamanan."),
        ("Sprint 2 Catatan Kesehatan", "Menyediakan dashboard, profil kesehatan, BMI, dan jurnal owner scoped.", {"DASH", "HPR", "BMI", "JRN"}, "Data kesehatan privat tervalidasi, terenkripsi bila sensitif, dan tidak dapat diakses user lain."),
        ("Sprint 3 Nutrisi dan Makanan", "Menyediakan target nutrisi, meal tracking, analisis foto, dan menu sehat.", {"NUT", "MEAL", "FOOD", "MENU"}, "Total nutrisi berasal dari item aktual dan hasil AI wajib ditinjau sebelum menjadi meal."),
        ("Sprint 4 Asisten Kesehatan", "Menyediakan Healbot dan pemeriksaan gejala dengan batas keselamatan medis.", {"AST", "SYM"}, "Emergency detection berjalan lebih dahulu, output tidak aman ditolak, dan data tersimpan tetap owner scoped."),
        ("Sprint 5 Insight dan Goal", "Menyediakan tren, insight personal, dan health goal dengan progres aktual.", {"INS", "GOAL"}, "Tren tidak mengarang data dan progres goal dihitung backend dari source record."),
        ("Sprint 6 Health Plan", "Menyediakan rencana kesehatan harian serta task yang dapat diselesaikan secara sah.", {"PLAN"}, "Satu plan per user dan tanggal, generate idempoten, serta task data derived tidak dapat dipalsukan selesai."),
        ("Sprint 7 Notifikasi dan Operasional", "Menyediakan reminder, notifikasi persisten, realtime, dashboard Admin, dan kontrol audit.", {"NOT", "ADM", "OPS"}, "Notifikasi dideduplikasi, quiet hours dihormati, realtime bukan syarat durability, dan Admin hanya melihat agregat."),
    ]
    for title, goal, prefixes, done in sprint_definitions:
        add_heading(doc, title, 2)
        sprint_records = [r for r in confirmed if r.get("Backlog ID", "").split("-")[1] in prefixes]
        ids = ", ".join(r.get("Backlog ID", "") for r in sprint_records)
        add_key_value_table(doc, [
            ("Tujuan sprint", goal),
            ("Backlog", ids),
            ("Hasil utama", "; ".join(r.get("Business Goal", "") for r in sprint_records)),
            ("Definition of done", done),
            ("Validasi", "Happy path, validasi input, akses tanpa autentikasi, akses lintas user, empty state, API shape, dan fallback sesuai fitur."),
        ], font_size=8.5)
    add_heading(doc, "Backlog Setelah Sprint Tujuh", 2)
    add_paragraph(
        doc,
        "Backlog planned mencakup manajemen user dan katalog oleh Admin, telemetri AI, error monitoring, "
        "review audit, konfigurasi sistem, serta ekspor laporan. Item tersebut memerlukan sprint lanjutan "
        "setelah route, workflow, authorization, dan acceptance criteria disetujui.",
    )

    # Chapter V Use Case Descriptions
    add_heading(doc, "BAB V Use Case Description", 1)
    add_paragraph(
        doc,
        "Bab ini memuat 43 use case terkonfirmasi. Setiap deskripsi membedakan prasyarat, pascakondisi, "
        "skenario sukses, alur alternatif, dan alur pengecualian. Operasi privat selalu mengikuti "
        "pemeriksaan kepemilikan di sisi server.",
    )
    core_fields = [
        "ID Use Case", "Nama Use Case", "Deskripsi dan Tujuan", "Cakupan", "Tingkat", "Aktor Utama",
        "Aktor Pendukung / Sistem Eksternal", "Pemicu", "Prasyarat", "Pascakondisi", "Aturan Bisnis",
        "Kebutuhan Data", "Pertimbangan Otorisasi dan Privasi",
    ]
    for domain_index, (domain_title, use_cases) in enumerate(domains):
        add_heading(doc, domain_title, 2)
        for uc_index, uc in enumerate(use_cases):
            if uc_index > 0:
                doc.add_page_break()
            add_heading(doc, f"{uc['id']} {uc['name']}", 3)
            rows = []
            for field in core_fields:
                value = uc["table"].get(field, "")
                if field == "ID Use Case":
                    value = uc["id"]
                elif field == "Nama Use Case":
                    value = uc["name"]
                rows.append((field, value))
            add_key_value_table(doc, rows, key_width=2.15, value_width=4.75, font_size=8.2)
            trace_parts = []
            for field in ("Backlog Terkait", "Kasus Uji Terkait", "Bukti Implementasi", "Asumsi dan Pertanyaan Terbuka"):
                value = uc["table"].get(field, "")
                if value:
                    trace_parts.append(f"{field}: {value}")
            if trace_parts:
                add_paragraph(doc, " ".join(trace_parts), space_after=5)
            add_flow_heading(doc, "Skenario Sukses Utama")
            for item in uc["flows"].get("Skenario Sukses Utama", []):
                add_numbered(doc, item)
            add_flow_heading(doc, "Alur Alternatif")
            for item in uc["flows"].get("Alur Alternatif", []):
                add_bullet(doc, item)
            add_flow_heading(doc, "Alur Pengecualian")
            for item in uc["flows"].get("Alur Pengecualian", []):
                add_bullet(doc, item)

    # Chapter VI Use Case Diagrams
    new_section(doc, "portrait")
    add_heading(doc, "BAB VI Use Case Diagram", 1)
    add_paragraph(
        doc,
        "Use case diagram menggunakan satu system boundary HEALO dan dua aktor bisnis, yaitu User dan "
        "Admin. Diagram overview memberi peta ringkas, sedangkan enam diagram domain memuat seluruh "
        "43 use case terkonfirmasi.",
    )
    usecase_figures = [
        ("00-overview.png", "Overview Use Case HEALO", "Ringkasan kelompok kemampuan utama HEALO dan hubungan aktor User serta Admin."),
        ("01-public-auth-account.png", "Publik Autentikasi dan Akun", "Sepuluh use case untuk landing page, autentikasi, bahasa, profil akun, dan penghapusan akun."),
        ("02-health-records.png", "Dashboard dan Catatan Kesehatan", "Tujuh use case untuk dashboard, profil kesehatan, BMI, jurnal, dan tren."),
        ("03-nutrition-food.png", "Nutrisi dan Makanan", "Sembilan use case untuk profil nutrisi, meal, analisis foto makanan, dan menu sehat."),
        ("04-health-ai.png", "Healbot dan Pemeriksaan Gejala", "Lima use case untuk percakapan Healbot, pemeriksaan gejala, riwayat, dan jurnal."),
        ("05-insights-goals-plan.png", "Insight Goal dan Health Plan", "Delapan use case untuk insight, tren, goal, plan, task, dan personalisasi."),
        ("06-notifications-admin.png", "Notifikasi dan Administrasi", "Empat use case untuk pusat notifikasi, preferensi, reminder, dan dashboard Admin."),
    ]
    figure_no = 1
    for filename, title, description in usecase_figures:
        path = UC_DIAGRAM_DIR / filename
        with Image.open(path) as img:
            orientation = "landscape" if img.width / img.height > 1.15 else "portrait"
        new_section(doc, orientation)
        add_heading(doc, title, 2)
        add_paragraph(doc, description, keep_with_next=True)
        if orientation == "landscape":
            add_image(doc, path, max_width=9.4, max_height=5.9, title=title, description=description)
        else:
            add_image(doc, path, max_width=6.7, max_height=7.8, title=title, description=description)
        p = doc.add_paragraph(style="Caption")
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        run = p.add_run(f"Gambar {figure_no} {title}")
        set_run_font(run, size=9, italic=True, color="000000")
        figure_no += 1

    # Chapter VII Class Diagrams
    new_section(doc, "portrait")
    add_heading(doc, "BAB VII Class Diagram", 1)
    add_paragraph(
        doc,
        "Class diagram merepresentasikan 20 model Eloquent, 38 service, dua provider interface, "
        "data object penting, job, event, dan command. Diagram domain memisahkan relasi data dari "
        "dependency service agar multiplicity dan tanggung jawab tetap terbaca.",
    )
    class_figures = [
        ("00-domain-overview.png", "Overview Model Domain", "Relasi utama seluruh 20 model Eloquent HEALO."),
        ("01-health-records.png", "Class Diagram Catatan Kesehatan", "Model, service, value object, dan enum untuk akun, profil kesehatan, BMI, dan jurnal."),
        ("02-nutrition-food.png", "Class Diagram Nutrisi dan Makanan", "Model nutrisi, meal, analisis makanan, menu sehat, service, dan provider contract."),
        ("03-health-ai.png", "Class Diagram Health AI", "Percakapan, pesan, asesmen, safety pipeline, dan provider Health AI."),
        ("04-insights-goals-plan.png", "Class Diagram Insight Goal dan Plan", "Service insight, goal progress, plan generation, task, dan personalisasi."),
        ("05-notifications-audit.png", "Class Diagram Notifikasi dan Audit", "Notifikasi persisten, preferensi, reminder, queue, broadcast, command, dan audit."),
        ("06-application-service-map.png", "Peta Application Service", "Inventaris visual 38 service dan dua provider contract beserta dependency utamanya."),
    ]
    for filename, title, description in class_figures:
        path = CLASS_DIAGRAM_DIR / filename
        with Image.open(path) as img:
            orientation = "landscape" if img.width / img.height > 1.15 else "portrait"
        new_section(doc, orientation)
        add_heading(doc, title, 2)
        add_paragraph(doc, description, keep_with_next=True)
        if orientation == "landscape":
            add_image(doc, path, max_width=9.4, max_height=5.9, title=title, description=description)
        else:
            add_image(doc, path, max_width=6.7, max_height=7.8, title=title, description=description)
        p = doc.add_paragraph(style="Caption")
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        run = p.add_run(f"Gambar {figure_no} {title}")
        set_run_font(run, size=9, italic=True, color="000000")
        figure_no += 1

    # Closing references
    new_section(doc, "portrait")
    add_heading(doc, "Lampiran Dasar Dokumentasi", 1)
    add_paragraph(
        doc,
        "Laporan disusun dari artefak as built yang dapat ditelusuri ke source code, skema, konfigurasi, "
        "dan pengujian. Daftar berikut menunjukkan sumber utama yang digunakan.",
    )
    for item in [
        "docs/architecture.md",
        "docs/implementation-roadmap.md",
        "docs/as-built/02-backlog-mapping/product-backlog-to-use-case-mapping.md",
        "docs/as-built/02-backlog-mapping/use-case-catalog.md",
        "docs/as-built/03-use-case-descriptions/",
        "docs/as-built/04-use-case-diagrams/",
        "docs/as-built/05-class-diagrams/",
        "docs/as-built/06-activity-diagrams/workflow-use-case-matrix.md",
    ]:
        add_bullet(doc, item)
    add_heading(doc, "Batas Interpretasi", 2)
    add_paragraph(
        doc,
        "Backlog dan sprint planning pada laporan ini adalah rekonstruksi dari implementasi. Status "
        "CONFIRMED menunjukkan dukungan kode dan atau pengujian, bukan persetujuan UAT. Item PLANNED "
        "tidak dimasukkan ke dalam system boundary use case as built.",
    )

    set_headers_footers(doc)

    settings = doc.settings._element
    update_fields = settings.find(qn("w:updateFields"))
    if update_fields is None:
        update_fields = OxmlElement("w:updateFields")
        settings.append(update_fields)
    update_fields.set(qn("w:val"), "true")

    OUTPUT.parent.mkdir(parents=True, exist_ok=True)
    doc.save(OUTPUT)
    print(OUTPUT)


if __name__ == "__main__":
    build_report()
