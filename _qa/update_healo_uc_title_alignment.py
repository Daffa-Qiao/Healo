from pathlib import Path
import os
import fitz

from update_healo_pdf import PDF_PATH, replace_page, uc11_page, uc13_page

doc = fitz.open(PDF_PATH)
replace_page(doc, 29, uc11_page())
replace_page(doc, 31, uc13_page())
doc[29].insert_text((580, 775), "29", fontname="tiro", fontsize=10, color=(0, 0, 0))
doc[31].insert_text((580, 775), "31", fontname="tiro", fontsize=10, color=(0, 0, 0))
temp = PDF_PATH.with_name("PROJECT REPORT HEALO.title-aligned.pdf")
doc.save(temp, garbage=4, deflate=True)
doc.close()
os.replace(temp, PDF_PATH)

final = fitz.open(PDF_PATH)
assert len(final) == 37
for index, expected in ((29, "UC-11 - Mengelola akun"), (31, "UC-13 - Mengelola master data menu sehat")):
    text = final[index].get_text()
    assert expected in text
    title = next(span for block in final[index].get_text("dict")["blocks"] for line in block.get("lines", []) for span in line["spans"] if expected in span["text"])
    assert title["bbox"][0] < 70
    assert title["color"] == 0
print("UC-11 and UC-13 titles are black and left aligned.")
