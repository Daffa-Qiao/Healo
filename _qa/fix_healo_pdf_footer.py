from pathlib import Path
import os
import fitz

path = Path(r"D:\Healo\docs\product-planning\PROJECT REPORT HEALO.pdf")
doc = fitz.open(path)
for index in range(33, 37):
    page = doc[index]
    page.add_redact_annot(fitz.Rect(548, 736, 568, 755), fill=(1, 1, 1))
    page.apply_redactions()
temp = path.with_name("PROJECT REPORT HEALO.footer-fixed.pdf")
doc.save(temp, garbage=4, deflate=True)
doc.close()
os.replace(temp, path)

final = fitz.open(path)
footer_numbers = []
for index, page in enumerate(final):
    numbers = []
    for block in page.get_text("dict")["blocks"]:
        for line in block.get("lines", []):
            for span in line["spans"]:
                value = span["text"].strip()
                x0, y0, _, _ = span["bbox"]
                if value.isdigit() and x0 > 530 and y0 > 720:
                    numbers.append(value)
    footer_numbers.append((index + 1, numbers))
assert len(final) == 37
assert all(len(numbers) <= 1 for _, numbers in footer_numbers)
assert all(round(page.rect.width) == 612 and round(page.rect.height) == 792 for page in final)
print("Pages:", len(final), "all portrait; duplicate footer scan:", footer_numbers[-5:])
