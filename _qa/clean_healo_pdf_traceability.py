from pathlib import Path
import os
import fitz

path = Path(r"D:\Healo\docs\product-planning\PROJECT REPORT HEALO.pdf")
doc = fitz.open(path)
page = doc[34]
cell = fitz.Rect(218, 625, 306, 704)
page.add_redact_annot(cell, fill=(1, 1, 1))
page.apply_redactions()
page.insert_textbox(
    fitz.Rect(225, 635, 300, 692),
    "UC-11 (akun); bahasa bukan UC bisnis",
    fontname="tiro",
    fontsize=8.2,
    lineheight=1.15,
    color=(0, 0, 0),
)
page.draw_rect(fitz.Rect(217.75, 625.39, 304.2, 700.51), color=(0.55, 0.55, 0.55), width=0.5)
temp = path.with_name("PROJECT REPORT HEALO.traceability-fixed.pdf")
doc.save(temp, garbage=4, deflate=True)
doc.close()
os.replace(temp, path)
final = fitz.open(path)
text = final[34].get_text()
assert "Mengubah Bahasa" not in text
assert "bahasa\nbukan UC bisnis" in text
print("Updated language traceability; pages:", len(final))
