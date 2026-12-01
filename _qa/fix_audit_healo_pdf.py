from __future__ import annotations

import os
import sys
from pathlib import Path

import fitz

ROOT = Path(r"D:\Healo")
sys.path.insert(0, str(ROOT / "_qa"))
from update_healo_pdf import PDF_PATH, USECASE_IMAGE, uc09_page, uc10_page  # noqa: E402


def replace_page(doc: fitz.Document, index: int, replacement: fitz.Document) -> None:
    if len(replacement) != 1:
        raise ValueError(f"Replacement for page {index + 1} must be one page")
    doc.delete_page(index)
    doc.insert_pdf(replacement, from_page=0, to_page=0, start_at=index)


doc = fitz.open(PDF_PATH)
replace_page(doc, 27, uc09_page())  # visible page 28
replace_page(doc, 28, uc10_page())  # visible page 29
doc[27].insert_text((580, 775), "27", fontname="tiro", fontsize=10, color=(0, 0, 0))
doc[28].insert_text((580, 775), "28", fontname="tiro", fontsize=10, color=(0, 0, 0))

# Refresh the diagram and provide the audit's clarification directly below it.
diagram_page = doc[19]
diagram_page.draw_rect(fitz.Rect(92.25, 91.87, 519.51, 399.47), color=None, fill=(1, 1, 1), overlay=True)
diagram_page.insert_image(
    fitz.Rect(92.25, 91.87, 519.51, 373),
    filename=str(USECASE_IMAGE),
    keep_proportion=True,
    overlay=True,
)
diagram_page.draw_rect(fitz.Rect(54, 399, 558, 424), color=None, fill=(1, 1, 1), overlay=True)
diagram_page.insert_textbox(
    fitz.Rect(70, 378, 542, 396),
    "Gambar 1  Use Case Diagram HEALO",
    fontname="tibo",
    fontsize=10.5,
    align=1,
    color=(0, 0, 0),
)
note = (
    "Ellipse Mengunggah Foto Makanan merupakan bagian wajib UC-09, bukan use case mandiri. "
    "Setelah meninjau draft, User dapat memilih konfirmasi melalui UC-10 atau batal. "
    "Pembatalan menghapus draft/foto dan tidak membuat Meal maupun MealItem."
)
remaining = diagram_page.insert_textbox(
    fitz.Rect(64, 397, 548, 422),
    note,
    fontname="tiro",
    fontsize=8.3,
    lineheight=1.05,
    align=1,
    color=(0.18, 0.22, 0.27),
)
if remaining < 0:
    raise ValueError("Audit note does not fit below the use case figure")

# Keep the later traceability example aligned with the corrected optional flow.
traceability_page = doc[35]
traceability_page.add_redact_annot(fitz.Rect(54, 242, 563, 310), fill=(1, 1, 1))
traceability_page.apply_redactions()
traceability_note = (
    "UC-09 menyertakan upload foto wajib sebagai proses include, bukan use case mandiri.\n"
    "Setelah meninjau draft, User memilih konfirmasi (UC-10) atau membatalkan.\n"
    "Pembatalan menghapus draft/foto tanpa membuat Meal/MealItem.\n"
    "UC-10 memanggil FoodAnalysisService.confirm() hanya atas pilihan User."
)
remaining = traceability_page.insert_textbox(
    fitz.Rect(64, 244, 555, 309),
    traceability_note,
    fontname="tiro",
    fontsize=10.2,
    lineheight=1.35,
    color=(0, 0, 0),
)
if remaining < 0:
    raise ValueError("Corrected traceability example does not fit")

temp = PDF_PATH.with_name("PROJECT REPORT HEALO.audit-fixed.pdf")
doc.save(temp, garbage=4, deflate=True)
doc.close()
os.replace(temp, PDF_PATH)

final = fitz.open(PDF_PATH)
assert len(final) == 37
assert all(round(page.rect.width) == 612 and round(page.rect.height) == 792 for page in final)
assert "bukan use case mandiri" in final[19].get_text().lower()
assert "UC-09 - Mengisi kalori makanan" in final[27].get_text()
assert "pilihan ini" in final[28].get_text()
assert "use case include Mengonfirmasi Hasil" not in final[27].get_text()
assert "UC-10 memanggil FoodAnalysisService.confirm() hanya atas pilihan User." in " ".join(final[35].get_text().split())
for index, expected in ((29, "UC-11 - Mengelola akun"), (31, "UC-13 - Mengelola master data menu sehat")):
    spans = [
        span
        for block in final[index].get_text("dict")["blocks"]
        for line in block.get("lines", [])
        for span in line["spans"]
        if expected in span["text"]
    ]
    assert spans and spans[0]["bbox"][0] < 70 and spans[0]["color"] == 0

for page_index in (19, 27, 28, 35):
    final[page_index].get_pixmap(matrix=fitz.Matrix(1.5, 1.5), alpha=False).save(
        ROOT / "_qa" / f"audit-fixed-page-{page_index + 1:02}.png"
    )
final.close()
print(f"Updated and checked {PDF_PATH}")
