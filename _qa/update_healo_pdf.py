from __future__ import annotations

from io import BytesIO
from pathlib import Path

import fitz
from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.pagesizes import letter
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import inch
from reportlab.platypus import Paragraph, SimpleDocTemplate, Spacer, Table, TableStyle


ROOT = Path(r"D:\Healo")
PDF_PATH = ROOT / "docs/product-planning/PROJECT REPORT HEALO.pdf"
USECASE_IMAGE = ROOT / "docs/product-planning/diagrams/rendered/healo-use-case-diagram.png"
CLASS_IMAGE = ROOT / "docs/product-planning/diagrams/rendered/healo-class-diagram-portrait.png"
NAVY = colors.HexColor("#17345C")
GREEN = colors.HexColor("#247A69")
PALE = colors.HexColor("#EAF3F8")
GRAY = colors.HexColor("#4B5563")


def styles():
    base = getSampleStyleSheet()
    return {
        "title": ParagraphStyle("ReportTitle", parent=base["Heading2"], fontName="Times-Bold", fontSize=15, leading=19, textColor=NAVY, spaceAfter=9),
        "subtitle": ParagraphStyle("ReportSubtitle", parent=base["BodyText"], fontName="Times-Italic", fontSize=10.5, leading=14, textColor=GRAY, leftIndent=12, spaceAfter=10),
        "body": ParagraphStyle("ReportBody", parent=base["BodyText"], fontName="Times-Roman", fontSize=10.5, leading=14, spaceAfter=5),
        "small": ParagraphStyle("ReportSmall", parent=base["BodyText"], fontName="Times-Roman", fontSize=9.5, leading=12),
        "section": ParagraphStyle("ReportSection", parent=base["Heading3"], fontName="Times-Bold", fontSize=12, leading=15, textColor=NAVY, spaceBefore=8, spaceAfter=5),
        "case_title": ParagraphStyle("CaseTitle", parent=base["BodyText"], fontName="Times-Bold", fontSize=11, leading=14, alignment=TA_LEFT, textColor=colors.black, spaceAfter=7),
    }


def make_pdf_page(story) -> fitz.Document:
    output = BytesIO()
    doc = SimpleDocTemplate(output, pagesize=letter, leftMargin=57, rightMargin=57, topMargin=52, bottomMargin=54)
    doc.build(story)
    return fitz.open(stream=output.getvalue(), filetype="pdf")


def description_table(rows, widths=(150, 348)):
    s = styles()
    data = [[Paragraph("<b>Elemen</b>", s["small"]), Paragraph("<b>Deskripsi</b>", s["small"])]]
    data.extend([[Paragraph(label, s["small"]), Paragraph(value, s["small"])] for label, value in rows])
    table = Table(data, colWidths=widths, repeatRows=1, hAlign="LEFT")
    table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#E7E7E7")),
        ("GRID", (0, 0), (-1, -1), 0.55, colors.HexColor("#8A8A8A")),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("LEFTPADDING", (0, 0), (-1, -1), 7),
        ("RIGHTPADDING", (0, 0), (-1, -1), 7),
        ("TOPPADDING", (0, 0), (-1, -1), 5),
        ("BOTTOMPADDING", (0, 0), (-1, -1), 5),
    ]))
    return table


def numbered(items):
    s = styles()
    return [Paragraph(f"{i}.&nbsp;&nbsp;{item}", s["body"]) for i, item in enumerate(items, 1)]


def alternatives(items):
    s = styles()
    out = [Paragraph("Alternative/exception flow:", s["section"])]
    out.extend(Paragraph(f"A{i}.&nbsp;&nbsp;{item}", s["body"]) for i, item in enumerate(items, 1))
    return out


def uc11_page():
    s = styles()
    story = [Paragraph("UC-11 - Mengelola akun", s["case_title"])]
    story.append(description_table([
        ("Tujuan", "Mengelola identitas dan keamanan akun pengguna."),
        ("Aktor", "User yang telah login."),
        ("Precondition", "Pengguna telah login."),
        ("Trigger", "Pengguna membuka Pengaturan Akun."),
        ("Postcondition sukses", "Perubahan tersimpan, atau akun dihapus dan sesi diakhiri sesuai permintaan."),
        ("Postcondition gagal", "Data sebelumnya tetap utuh dan tidak ada perubahan parsial."),
    ]))
    story += [Paragraph("Main success scenario:", s["section"])]
    story += numbered([
        "Sistem menampilkan nama, email, dan tindakan pengaturan akun yang tersedia.",
        "Pengguna memperbarui nama/email, mengubah password, atau meminta penghapusan akun.",
        "Sistem memvalidasi perubahan dan meminta password saat ini untuk perubahan sensitif.",
        "Sistem menyimpan perubahan, meminta verifikasi ulang email bila diperlukan, dan mengakhiri sesi bila akun dihapus.",
    ])
    story += alternatives([
        "Email telah digunakan atau format perubahan tidak valid: sistem menampilkan kesalahan validasi dan mempertahankan data sebelumnya.",
        "Password saat ini salah: tindakan sensitif ditolak.",
        "Pengguna membatalkan penghapusan: akun dan sesi tetap aktif.",
        "Penghapusan gagal: sistem membatalkan perubahan parsial dan menampilkan pesan aman.",
    ])
    return make_pdf_page(story)


def us13_page():
    s = styles()
    story = [Paragraph("US-13 - Data master menu sehat", s["title"])]
    story.append(Paragraph("As a Admin, I want mengelola katalog menu sehat, so that User memperoleh informasi menu dan nutrisi yang akurat serta mutakhir.", s["subtitle"]))
    story.append(Paragraph("Acceptance criteria:", s["section"]))
    story += numbered([
        "Admin berwenang dapat menambah dan memperbarui nama, slug, tipe makan, preferensi diet, nilai nutrisi, bahan, persiapan, sumber, atribusi, serta status aktif menu.",
        "Slug harus unik; kategori dan nilai nutrisi harus lolos validasi.",
        "Admin dapat mengaktifkan atau menonaktifkan menu. Menu nonaktif tidak tampil pada katalog User.",
        "Penghapusan mengikuti aturan referensi dan retensi; bila tidak aman, Admin menonaktifkan menu.",
        "Pengelolaan katalog tidak memberi Admin akses ke data kesehatan privat User.",
    ])
    story.append(Spacer(1, 12))
    story.append(Paragraph("Kebutuhan dan backlog terkait", s["section"]))
    rows = [
        [Paragraph("<b>FR-14</b>", s["small"]), Paragraph("Admin mengelola data master menu sehat, termasuk informasi nutrisi dan status aktif katalog.", s["small"])],
        [Paragraph("<b>PB-17</b>", s["small"]), Paragraph("CRUD dan aktivasi data master menu sehat; estimasi 5 SP; dependensi PB-12 dan PB-02.", s["small"])],
    ]
    table = Table(rows, colWidths=(82, 416))
    table.setStyle(TableStyle([("GRID", (0, 0), (-1, -1), 0.55, colors.HexColor("#8A8A8A")), ("BACKGROUND", (0, 0), (0, -1), PALE), ("VALIGN", (0, 0), (-1, -1), "TOP"), ("PADDING", (0, 0), (-1, -1), 7)]))
    story.append(table)
    return make_pdf_page(story)


def uc09_page():
    s = styles()
    story = [Paragraph("UC-09 - Mengisi kalori makanan", s["case_title"])]
    story.append(description_table([
        ("Tujuan", "Menghasilkan draft estimasi kalori dari foto dan menyimpan catatan hanya jika User mengonfirmasi."),
        ("Aktor", "User."),
        ("Precondition", "User telah login dan terverifikasi; profil nutrisi dapat diakses."),
        ("Trigger", "User memilih Isi kalori dari foto saat membuat catatan makanan."),
        ("Postcondition sukses", "Draft tersedia untuk ditinjau. Meal dan MealItem hanya dibuat jika User memilih UC-10."),
        ("Postcondition gagal", "Tidak ada Meal/MealItem baru; foto dan draft ditangani sesuai kebijakan retensi."),
    ]))
    story += [Paragraph("Main success scenario:", s["section"])]
    story += numbered([
        "User memulai pengisian kalori dari foto. UC-09 menyertakan proses wajib Mengunggah Foto Makanan.",
        "Sistem memvalidasi tipe, ukuran, dan integritas file, lalu menyimpan foto pada storage privat milik User.",
        "Sistem membuat FoodAnalysis berstatus processing dan menetapkan waktu kedaluwarsa.",
        "Sistem mengirim file ke FoodAnalysisProviderInterface dengan data minimum.",
        "Sistem menerima nama makanan, porsi, kalori, makronutrisi, confidence, dan identitas provider.",
        "Sistem memvalidasi serta mengenkripsi hasil, lalu menampilkan draft untuk diperiksa atau dikoreksi.",
        "Setelah review, User memilih Konfirmasi melalui UC-10 atau Batal. Jika batal, sistem menghapus draft dan foto; Meal dan MealItem tidak dibuat.",
    ])
    story += [Paragraph("Rincian proses include - Mengunggah Foto Makanan:", s["section"])]
    story.append(Paragraph("Upload foto adalah bagian wajib UC-09, bukan use case mandiri bernomor. Sistem memvalidasi foto, menyimpannya di storage privat, dan meneruskan referensinya untuk analisis. Foto tidak mempunyai URL publik.", s["body"]))
    story += alternatives([
        "Format, ukuran, atau integritas file tidak valid: upload ditolak sebelum provider dipanggil.",
        "Rate limit tercapai: request ditolak sementara.",
        "Provider timeout atau memberi format invalid: foto dibersihkan, status gagal dicatat, dan pesan aman ditampilkan.",
        "Provider eksternal tidak dikonfigurasi: sistem memakai implementasi demo lokal sesuai konfigurasi.",
        "Draft melewati masa retensi: scheduled cleanup menghapus file privat.",
    ])
    return make_pdf_page(story)


def uc10_page():
    s = styles()
    story = [Paragraph("UC-10 - Mengonfirmasi hasil", s["case_title"])]
    story.append(description_table([
        ("Tujuan", "Menyimpan hasil analisis foto sebagai meal dan item makanan setelah dikonfirmasi User."),
        ("Aktor", "User."),
        ("Precondition", "UC-09 menghasilkan draft milik User dengan status review."),
        ("Trigger", "Setelah meninjau draft UC-09, User memilih Konfirmasi dan simpan. UC-10 hanya berjalan atas pilihan ini."),
        ("Postcondition sukses", "Meal dan item dibuat atomik; analisis berstatus confirmed dan foto dihapus."),
        ("Postcondition gagal", "Meal tidak dibuat sebagian dan draft tetap dapat diperbaiki jika statusnya masih review."),
    ]))
    story += [Paragraph("Main success scenario:", s["section"])]
    story += numbered([
        "Sistem memeriksa kepemilikan dan memastikan draft berstatus review.",
        "Sistem menampilkan nama makanan, porsi, kalori, confidence, dan makronutrisi untuk diperiksa.",
        "User mengoreksi data bila diperlukan dan memilih Konfirmasi dan simpan.",
        "Sistem memvalidasi seluruh nilai final yang dikirim.",
        "Dalam satu transaksi, sistem membuat Meal dan seluruh MealItem dengan sumber AI estimate.",
        "Sistem menghitung total meal, memperbarui ringkasan nutrisi, dan mengubah status analisis menjadi confirmed.",
        "Sistem mengarahkan User ke detail meal.",
    ])
    story += alternatives([
        "Draft bukan milik User: akses ditolak.",
        "Draft sudah confirmed/failed atau telah dibatalkan: konfirmasi ditolak.",
        "User memilih Batal sebelum menjalankan UC-10: UC-10 tidak dijalankan, draft dan foto dihapus, dan Meal/MealItem tidak dibuat.",
        "Nilai koreksi tidak valid: sistem menampilkan error tanpa membuat meal.",
        "Pembuatan salah satu item gagal: seluruh transaksi di-rollback.",
        "Penghapusan file gagal: sistem mencatat kegagalan cleanup tanpa mengekspos path privat.",
    ])
    return make_pdf_page(story)


def upload_photo_description_page():
    s = styles()
    story = [Paragraph("Deskripsi Use Case Include - Mengunggah Foto Makanan", s["case_title"])]
    story.append(description_table([
        ("Tujuan", "Menerima foto makanan secara privat sebagai masukan untuk analisis pada UC-09."),
        ("Aktor", "User, melalui UC-09."),
        ("Precondition", "UC-09 sedang berjalan dan User telah memilih foto makanan."),
        ("Trigger", "UC-09 menyertakan proses upload setelah User memilih foto."),
        ("Postcondition sukses", "Foto tervalidasi, tersimpan pada storage privat, dan referensinya tersedia untuk analisis UC-09."),
        ("Postcondition gagal", "Foto tidak diteruskan ke provider dan tidak menghasilkan draft analisis."),
    ]))
    story += [Paragraph("Main success scenario:", s["section"])]
    story += numbered([
        "User memilih atau mengambil foto makanan.",
        "Sistem memeriksa format, ukuran, dan integritas file.",
        "Sistem menyimpan foto di storage privat yang terkait dengan User aktif.",
        "Sistem meneruskan referensi foto privat ke UC-09 untuk dianalisis.",
    ])
    story += alternatives([
        "File tidak didukung, terlalu besar, atau rusak: sistem menolak upload dan menampilkan pesan validasi.",
        "Penyimpanan gagal: sistem tidak memulai analisis dan menampilkan pesan aman.",
        "Batas upload tercapai: sistem menolak permintaan sementara.",
    ])
    story.append(Spacer(1, 8))
    story.append(Paragraph("Upload foto adalah proses wajib di dalam UC-09, bukan use case mandiri bernomor. Foto tidak mempunyai URL publik.", s["body"]))
    return make_pdf_page(story)


def uc13_page():
    s = styles()
    story = [Paragraph("UC-13 - Mengelola master data menu sehat", s["case_title"])]
    story.append(description_table([
        ("Tujuan", "Menjaga data katalog menu sehat agar informasi bagi User akurat dan mutakhir."),
        ("Aktor", "Admin."),
        ("Precondition", "Admin telah login dan berwenang mengelola katalog."),
        ("Trigger", "Admin memilih Master Data Menu Sehat di area administrasi."),
        ("Postcondition sukses", "Data menu tersimpan atau status aktif diperbarui; katalog User menggunakan versi aktif terbaru."),
        ("Postcondition gagal", "Data sebelumnya tetap utuh dan perubahan tidak tersimpan sebagian."),
    ]))
    story += [Paragraph("Main success scenario:", s["section"])]
    story += numbered([
        "Sistem menampilkan daftar menu dengan nama, slug, tipe makan, preferensi diet, nilai nutrisi, sumber, dan status aktif.",
        "Admin memilih menambah atau memperbarui, mengaktifkan, menonaktifkan, atau menghapus menu.",
        "Admin mengisi informasi menu dan nutrisi yang diwajibkan.",
        "Sistem memvalidasi field wajib, keunikan slug, kategori, nilai nutrisi non-negatif, dan sumber.",
        "Sistem menyimpan perubahan; menu nonaktif tidak ditampilkan dalam katalog User.",
        "Sistem menampilkan konfirmasi dan daftar terbaru kepada Admin.",
    ])
    story += alternatives([
        "Slug sudah digunakan: penyimpanan ditolak dan Admin diminta memasukkan slug unik.",
        "Kategori atau nilai nutrisi tidak valid: field ditandai tanpa mengubah data tersimpan.",
        "Admin tidak berwenang: akses ditolak dan percobaan dicatat sesuai kebijakan audit.",
        "Penghapusan tidak aman karena referensi atau retensi: Admin diminta menonaktifkan menu.",
        "Penyimpanan gagal: perubahan dibatalkan seluruhnya dan pesan aman ditampilkan.",
    ])
    story += [Spacer(1, 6), Paragraph("Keterlacakan: FR-14 / US-13 / PB-17. Implementasi saat ini baru menyediakan HealthyMenuController.index(); action administrasi CRUD perlu ditambahkan.", s["small"])]
    return make_pdf_page(story)


def backlog_continuation_page():
    s = styles()
    rows = [
        ["ID", "Product Backlog Item", "Prioritas", "Estimasi", "Dependensi"],
        ["PB-07", "US-06 - CRUD meal dan meal item", "High", "8 SP", "PB-01, PB-02"],
        ["PB-08", "US-07 - Ringkasan nutrisi harian dan mingguan", "High", "5 SP", "PB-06, PB-07"],
        ["PB-09", "Dashboard gabungan dua modul", "Medium", "5 SP", "PB-03-PB-08"],
        ["PB-10", "US-08 - Upload privat dan draft analisis foto makanan", "Medium", "8 SP", "PB-07, PB-02"],
        ["PB-11", "US-09 - Review, koreksi, konfirmasi, dan pembatalan draft", "Medium", "5 SP", "PB-10, PB-07"],
        ["PB-12", "US-10 - Pencarian dan filter menu sehat", "Low", "5 SP", "PB-06"],
        ["PB-13", "US-12 - Pengaturan akun dan bahasa", "Medium", "5 SP", "PB-01"],
        ["PB-14", "REST API v1 untuk fungsi utama", "Medium", "8 SP", "PB-02-PB-12"],
        ["PB-15", "Dashboard administratif berbatas privasi", "Low", "3 SP", "PB-01, PB-02"],
        ["PB-16", "Hardening, accessibility, localization, dan production build", "High", "5 SP", "Seluruh PBI rilis"],
        ["PB-17", "US-13 - CRUD dan aktivasi data master menu sehat", "Medium", "5 SP", "PB-12, PB-02"],
    ]
    data = [[Paragraph(f"<b>{v}</b>", s["small"]) for v in row] for row in rows]
    table = Table(data, colWidths=(48, 232, 62, 58, 100), repeatRows=1)
    table.setStyle(TableStyle([
        ("BACKGROUND", (0, 0), (-1, 0), colors.HexColor("#E7E7E7")),
        ("GRID", (0, 0), (-1, -1), 0.45, colors.HexColor("#8A8A8A")),
        ("VALIGN", (0, 0), (-1, -1), "TOP"),
        ("LEFTPADDING", (0, 0), (-1, -1), 4), ("RIGHTPADDING", (0, 0), (-1, -1), 4),
        ("TOPPADDING", (0, 0), (-1, -1), 4), ("BOTTOMPADDING", (0, 0), (-1, -1), 4),
    ]))
    story = [table, Spacer(1, 12), Paragraph("Product Goal", s["section"]), Paragraph("HEALO membantu pengguna membangun catatan kesehatan dan nutrisi yang privat, terstruktur, dan mudah ditinjau. PB-17 menambahkan pengelolaan katalog sehat oleh Admin tanpa membuka data kesehatan privat.", s["body"]), Paragraph("Hubungan Product Goal dengan backlog:", s["body"])]
    story += [Paragraph("•&nbsp;&nbsp;PB-01 dan PB-02 menyediakan identitas serta batas kepemilikan data.", s["body"]), Paragraph("•&nbsp;&nbsp;PB-03 sampai PB-05 membentuk Personal Health Records.", s["body"]), Paragraph("•&nbsp;&nbsp;PB-06 sampai PB-08 membentuk Nutrition &amp; Food.", s["body"]), Paragraph("•&nbsp;&nbsp;PB-09 sampai PB-16 melengkapi dashboard, analisis, akses kanal, dan kualitas rilis.", s["body"]), Paragraph("•&nbsp;&nbsp;PB-17 menjaga katalog menu sehat melalui proses administrasi yang terotorisasi.", s["body"])]
    return make_pdf_page(story)


def replace_page(doc: fitz.Document, index: int, replacement: fitz.Document):
    doc.delete_page(index)
    doc.insert_pdf(replacement, from_page=0, to_page=0, start_at=index)


def main():
    doc = fitz.open(PDF_PATH)
    replace_page(doc, 28, uc11_page())
    replace_page(doc, 13, backlog_continuation_page())
    doc.insert_pdf(us13_page(), from_page=0, to_page=0, start_at=13)
    # Insert the new process after the existing UC-12 page.
    doc.insert_pdf(uc13_page(), from_page=0, to_page=0, start_at=31)

    # Refresh the embedded diagrams from the current source renderings.
    doc[19].draw_rect(fitz.Rect(92.25, 91.87, 519.51, 399.47), color=None, fill=(1, 1, 1), overlay=True)
    doc[19].insert_image(fitz.Rect(92.25, 91.87, 519.51, 399.47), filename=str(USECASE_IMAGE), keep_proportion=True, overlay=True)
    doc[32].draw_rect(fitz.Rect(54, 82, 558, 523), color=None, fill=(1, 1, 1), overlay=True)
    doc[32].insert_image(fitz.Rect(54, 82, 558, 523), filename=str(CLASS_IMAGE), keep_proportion=True, overlay=True)

    # Rebuild visible page numbers after adding two portrait pages.
    for i, page in enumerate(doc):
        if i == 0:
            continue
        page.add_redact_annot(fitz.Rect(548, 754, 602, 785), fill=(1, 1, 1))
        page.apply_redactions()
        page.insert_text((580, 775), str(i), fontname="tiro", fontsize=10, color=(0, 0, 0), overlay=True)

    temp = PDF_PATH.with_name("PROJECT REPORT HEALO.updated.pdf")
    doc.save(temp, garbage=4, deflate=True)
    doc.close()
    temp.replace(PDF_PATH)
    final = fitz.open(PDF_PATH)
    assert len(final) == 37
    assert all(round(p.rect.width) == 612 and round(p.rect.height) == 792 for p in final)
    all_text = "\n".join(p.get_text() for p in final)
    assert "UC-13 - Mengelola master data menu sehat" in all_text
    assert "PB-17" in all_text
    print(f"Updated {PDF_PATH} ({len(final)} portrait pages)")


if __name__ == "__main__":
    main()
