from __future__ import annotations

import math
import re
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont
from docx import Document
from docx.enum.section import WD_ORIENT, WD_SECTION
from docx.enum.table import WD_CELL_VERTICAL_ALIGNMENT, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_BREAK, WD_LINE_SPACING
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Inches, Pt, RGBColor


ROOT = Path(r"D:\Healo")
SOURCE = ROOT / "docs/product-planning/HEALO-product-discovery-charter-backlog-sprint-system-model.md"
OUT = ROOT / "docs/product-planning/HEALO-Analisis-Produk-dan-Model-Sistem.docx"
QA = ROOT / "_qa/docx-healo"
DIAGRAMS = ROOT / "docs/product-planning/diagrams/rendered"
USECASE_PNG = DIAGRAMS / "healo-use-case-diagram.png"
CLASS_PNG = DIAGRAMS / "healo-class-diagram.png"
PDF_CLASS_PNG = DIAGRAMS / "healo-class-diagram-portrait.png"
NAVY = "17345C"
GREEN = "159A70"
PALE_BLUE = "EEF4F8"
PALE_GREEN = "ECF8F3"
LIGHT_GRAY = "D9D9D9"
TEXT_GRAY = "4B5563"
WHITE = "FFFFFF"
BLACK = "000000"


def font(size: int, bold: bool = False) -> ImageFont.FreeTypeFont:
    name = "arialbd.ttf" if bold else "arial.ttf"
    return ImageFont.truetype(str(Path(r"C:\Windows\Fonts") / name), size=size)


def clean_text(text: str) -> str:
    return (
        text.replace("—", " - ")
        .replace("–", "-")
        .replace("’", "'")
        .replace("“", '"')
        .replace("”", '"')
        .replace("…", "...")
        .replace("×", "x")
        .replace("→", "->")
    )


def wrap_text(draw: ImageDraw.ImageDraw, text: str, fnt, max_width: int) -> list[str]:
    words = text.split()
    if not words:
        return [""]
    lines: list[str] = []
    current = words[0]
    for word in words[1:]:
        trial = current + " " + word
        if draw.textbbox((0, 0), trial, font=fnt)[2] <= max_width:
            current = trial
        else:
            lines.append(current)
            current = word
    lines.append(current)
    return lines


def centered_text(draw, box, text, fnt, fill="#17345C", spacing=6):
    x1, y1, x2, y2 = box
    lines = wrap_text(draw, text, fnt, x2 - x1 - 30)
    heights = [draw.textbbox((0, 0), line, font=fnt)[3] for line in lines]
    total = sum(heights) + spacing * (len(lines) - 1)
    y = y1 + (y2 - y1 - total) / 2
    for line, h in zip(lines, heights):
        bbox = draw.textbbox((0, 0), line, font=fnt)
        x = x1 + (x2 - x1 - (bbox[2] - bbox[0])) / 2
        draw.text((x, y), line, font=fnt, fill=fill)
        y += h + spacing


def draw_actor(draw, x, y, label):
    stroke = "#17345C"
    draw.ellipse((x - 25, y - 95, x + 25, y - 45), outline=stroke, width=5)
    draw.line((x, y - 45, x, y + 35), fill=stroke, width=5)
    draw.line((x - 48, y - 5, x + 48, y - 5), fill=stroke, width=5)
    draw.line((x, y + 35, x - 42, y + 90), fill=stroke, width=5)
    draw.line((x, y + 35, x + 42, y + 90), fill=stroke, width=5)
    centered_text(draw, (x - 150, y + 100, x + 150, y + 185), label, font(25, True), stroke)


def arrow(draw, start, end, color="#52677F", width=4, dashed=False):
    x1, y1 = start
    x2, y2 = end
    if dashed:
        length = math.hypot(x2 - x1, y2 - y1)
        if length:
            dx, dy = (x2 - x1) / length, (y2 - y1) / length
            pos = 0
            while pos < length:
                a, b = pos, min(pos + 18, length)
                draw.line((x1 + dx * a, y1 + dy * a, x1 + dx * b, y1 + dy * b), fill=color, width=width)
                pos += 30
    else:
        draw.line((x1, y1, x2, y2), fill=color, width=width)
    angle = math.atan2(y2 - y1, x2 - x1)
    size = 16
    p1 = (x2 - size * math.cos(angle - 0.5), y2 - size * math.sin(angle - 0.5))
    p2 = (x2 - size * math.cos(angle + 0.5), y2 - size * math.sin(angle + 0.5))
    draw.polygon([(x2, y2), p1, p2], fill=color)


def create_use_case_diagram(path: Path):
    img = Image.new("RGB", (2500, 1750), "white")
    draw = ImageDraw.Draw(img)
    draw.text((1250, 25), "Use Case Diagram HEALO", font=font(43, True), fill="#000000", anchor="ma")
    system = (300, 100, 2160, 1615)
    draw.rounded_rectangle(system, radius=190, outline="#17345C", width=5, fill="#FCFDFE")
    draw.text((1230, 116), "HEALO", font=font(22, True), fill="#17345C", anchor="ma")
    draw_actor(draw, 130, 850, "User")
    draw_actor(draw, 2370, 850, "Admin")

    specs = {
        "UC01": (420, 130, 1100, 215, "Mendaftar Akun"),
        "UC02": (420, 245, 1100, 330, "Melakukan Login"),
        "UC03": (420, 360, 1100, 445, "Mengelola Profil Kesehatan"),
        "UC04": (420, 475, 1100, 560, "Mencatat BMI"),
        "UC05": (420, 590, 1100, 675, "Mengelola Jurnal Kesehatan"),
        "UC06": (420, 705, 1100, 790, "Mengatur Profil Nutrisi"),
        "UC07": (420, 820, 1100, 905, "Mengelola Catatan Makanan"),
        "UC08": (420, 935, 1100, 1020, "Melihat Ringkasan Nutrisi"),
        "UC09": (420, 1050, 1100, 1135, "Mengisi Kalori Makanan"),
        "UC11": (420, 1165, 1100, 1250, "Mengelola Akun"),
        "UC12": (420, 1280, 1100, 1365, "Menelusuri Menu Sehat"),
        "UC13": (1390, 1290, 2040, 1375, "Mengelola Master Data Menu Sehat"),
        "UPLOAD": (1390, 760, 2040, 845, "Mengunggah Foto Makanan"),
        "UC10": (1390, 880, 2040, 965, "Mengonfirmasi Hasil"),
    }
    boxes = {}
    for key, (x1, y1, x2, y2, label) in specs.items():
        box = (x1, y1, x2, y2)
        boxes[key] = box
        draw.ellipse(box, outline="#668AA3", width=3, fill="#EAF3F8")
        centered_text(draw, box, label, font(21, True), "#24455B", spacing=3)

    user_start = (205, 850)
    for key in ("UC01", "UC02", "UC03", "UC04", "UC05", "UC06", "UC07", "UC08", "UC09", "UC11", "UC12"):
        bx = boxes[key]
        endpoint = (bx[0], (bx[1] + bx[3]) // 2)
        draw.line([user_start, endpoint], fill="#748696", width=2)

    # Admin participates in the login process; no admin-management business flow is modeled.
    admin_start = (2295, 850)
    login = boxes["UC02"]
    login_y = (login[1] + login[3]) // 2
    draw.line([admin_start, (2190, 850), (2190, login_y), (login[2], login_y)], fill="#748696", width=2)
    admin_master = boxes["UC13"]
    master_y = (admin_master[1] + admin_master[3]) // 2
    draw.line([admin_start, (2240, 850), (2240, master_y), (admin_master[2], master_y)], fill="#748696", width=2)

    uc09, upload, uc10 = boxes["UC09"], boxes["UPLOAD"], boxes["UC10"]
    arrow(draw, (uc09[2], 1087), (upload[0], 802), color="#C17835", width=3, dashed=True)
    draw.text((1140, 930), "<<include>>", font=font(18, True), fill="#8E5929")
    arrow(draw, (uc10[0], 922), (uc09[2], 1105), color="#277A68", width=3, dashed=True)
    draw.text((1135, 1010), "<<extend>>", font=font(18, True), fill="#277A68")

    note = (1375, 1000, 2105, 1148)
    draw.rounded_rectangle(note, radius=16, outline="#9AA9B7", width=2, fill="#FFF9E9")
    note_lines = [
        "Setelah meninjau draft, User memilih:",
        "konfirmasi (UC-10) atau batal.",
        "Batal menghapus draft/foto; Meal dan MealItem tidak dibuat.",
    ]
    for i, line in enumerate(note_lines):
        draw.text((1400, 1013 + i * 36), line, font=font(19, i == 0), fill="#34465A")

    draw.text((1230, 1650), "Upload foto adalah bagian UC-09, bukan use case mandiri. Konfirmasi bersifat opsional.", font=font(18), fill="#4B5563", anchor="ma")
    img.save(path, dpi=(300, 300))


def draw_class_box(draw, box, title, attrs, methods, header="#17345C", attr_size=22, method_size=20):
    x1, y1, x2, y2 = box
    draw.rounded_rectangle(box, radius=18, outline="#8091A5", width=4, fill="white")
    draw.rounded_rectangle((x1, y1, x2, y1 + 76), radius=18, fill=header)
    draw.rectangle((x1, y1 + 48, x2, y1 + 78), fill=header)
    centered_text(draw, (x1, y1, x2, y1 + 76), title, font(32, True), "#FFFFFF")
    y = y1 + 91
    for attr in attrs:
        draw.text((x1 + 22, y), f"- {attr}", font=font(attr_size), fill="#26384D")
        y += attr_size + 7
    draw.line((x1 + 1, y + 1, x2 - 1, y + 1), fill="#8091A5", width=2)
    y += 14
    for method in methods:
        signature = method if method.startswith(("+", "-", "#")) else f"+ {method}"
        draw.text((x1 + 22, y), signature, font=font(method_size), fill="#26384D")
        y += method_size + 6


def create_class_diagram(path: Path):
    img = Image.new("RGB", (3400, 2500), "white")
    draw = ImageDraw.Draw(img)
    draw.text((1700, 38), "Class Diagram HEALO", font=font(46, True), fill="#000000", anchor="ma")
    draw.text((700, 120), "Personal Health Records", font=font(31, True), fill="#159A70", anchor="ma")
    draw.text((2470, 120), "Nutrition and Food", font=font(31, True), fill="#159A70", anchor="ma")

    boxes = {
        "User": (1320, 145, 2080, 440),
        "HealthProfile": (100, 500, 780, 845),
        "BmiRecord": (870, 500, 1510, 790),
        "HealthJournal": (100, 1020, 780, 1425),
        "HealthJournalEntry": (870, 1040, 1510, 1325),
        "NutritionProfile": (1840, 500, 2570, 850),
        "Meal": (2660, 500, 3290, 800),
        "NutritionDailySummary": (1840, 1020, 2570, 1335),
        "MealItem": (2660, 1020, 3290, 1390),
        "FoodAnalysis": (1840, 1510, 2570, 1900),
        "HealthyMenu": (2660, 1510, 3290, 2185),
    }
    data = {
        "User": ["id: bigint", "name: string", "email: string", "locale: string", "role: UserRole"],
        "HealthProfile": ["heightCm: decimal", "weightKg: decimal", "birthDate: date", "activityLevel: ActivityLevel", "healthConditions: encrypted[]", "allergies: encrypted[]", "consentedAt: datetime"],
        "BmiRecord": ["heightCm: decimal", "weightKg: decimal", "bmi: decimal", "category: BmiCategory", "measuredAt: datetime"],
        "HealthJournal": ["title: string", "journalDate: date", "mood: Mood", "bloodPressure: int/int", "sleepHours: decimal", "waterLiters: decimal", "exerciseMinutes: int"],
        "HealthJournalEntry": ["type: JournalEntryType", "content: encrypted text", "sortOrder: int"],
        "NutritionProfile": ["dailyCalorieTarget: int", "activityLevel: ActivityLevel", "goal: NutritionGoal", "dietPreference: DietPreference", "foodPreferences: encrypted[]", "targetSource: string"],
        "Meal": ["mealDate: date", "mealType: MealType", "notes: encrypted text", "totalCalories: decimal"],
        "MealItem": ["foodName: string", "servingSize: decimal", "servingUnit: string", "calories: decimal", "proteinG: decimal", "carbohydratesG: decimal", "fatG: decimal", "source: NutritionSource"],
        "NutritionDailySummary": ["summaryDate: date", "calorieTarget: int", "caloriesConsumed: decimal", "caloriesRemaining: decimal", "mealsLogged: int"],
        "FoodAnalysis": ["imagePath: encrypted string", "status: FoodAnalysisStatus", "result: encrypted[]", "confidence: decimal", "provider: string", "analyzedAt: datetime", "confirmedAt: datetime"],
        "HealthyMenu": ["id: bigint", "name: string", "slug: string (unique)", "meal_type: string", "diet_preference: string", "calories: decimal", "protein_g: decimal", "carbohydrates_g: decimal", "fat_g: decimal", "ingredients: json", "preparation: text", "source: string", "attribution: string?", "active: boolean", "created_at: timestamp", "updated_at: timestamp"],
    }
    methods = {
        "User": ["isAdmin(): bool", "hasVerifiedEmail(): bool"],
        "HealthProfile": ["isComplete(): bool"], "BmiRecord": ["categoryLabel(): string"],
        "HealthJournal": ["addEntry(type, content): HealthJournalEntry"],
        "HealthJournalEntry": ["contentForOwner(): string"],
        "NutritionProfile": ["updateTarget(target, source): void"],
        "Meal": ["recalculateTotal(): decimal"], "MealItem": ["caloriesForServing(): decimal"],
        "NutritionDailySummary": ["refreshFromMeals(meals): void"],
        "FoodAnalysis": ["isReviewable(): bool", "markConfirmed(): void"],
        "HealthyMenu": ["# casts(): array"],
    }
    for name, box in boxes.items():
        draw_class_box(draw, box, name, data[name], methods[name], "#17345C" if name == "User" else "#247A69")

    user_bottom = (1700, 440)
    user_links = [
        ("HealthProfile", "0..1", "left"), ("BmiRecord", "0..*", "top"),
        ("HealthJournal", "0..*", "left"), ("NutritionProfile", "0..1", "top"),
        ("Meal", "0..*", "left"), ("NutritionDailySummary", "0..*", "left"),
        ("FoodAnalysis", "0..*", "left"),
    ]
    for target, label, side in user_links:
        bx = boxes[target]
        if target == "HealthProfile":
            draw.line([(user_bottom[0], user_bottom[1]), (800, 480), (800, 650), (bx[2], 650)], fill="#718096", width=4)
            lx, ly = bx[2] + 8, 630
        elif target == "HealthJournal":
            draw.line([(user_bottom[0], user_bottom[1]), (800, 480), (800, 1215), (bx[2], 1215)], fill="#718096", width=4)
            lx, ly = bx[2] + 8, 1190
        elif target == "Meal":
            draw.line([(user_bottom[0], user_bottom[1]), (2580, 480), (2580, 650), (bx[0], 650)], fill="#718096", width=4)
            lx, ly = 2587, 625
        elif target == "NutritionDailySummary":
            draw.line([(user_bottom[0], user_bottom[1]), (2580, 480), (2580, 1180), (bx[2], 1180)], fill="#718096", width=4)
            lx, ly = bx[2] + 8, 1155
        elif target == "FoodAnalysis":
            draw.line([(user_bottom[0], user_bottom[1]), (2580, 480), (2580, 1675), (bx[2], 1675)], fill="#718096", width=4)
            lx, ly = bx[2] + 8, 1650
        else:
            tx = (bx[0] + bx[2]) // 2
            ty = bx[1]
            draw.line((user_bottom[0], user_bottom[1], tx, ty), fill="#718096", width=4)
            lx, ly = tx + 8, ty - 34
        draw.text((lx, ly), label, font=font(19, True), fill="#52677F")
    draw.line((780, 1215, 870, 1180), fill="#52677F", width=5)
    draw.text((790, 1160), "1      0..*", font=font(18, True), fill="#52677F")
    draw.line((2975, 800, 2975, 1020), fill="#52677F", width=5)
    draw.text((2990, 895), "1 / 0..*", font=font(18, True), fill="#52677F")

    draw.rounded_rectangle((100, 2250, 3290, 2440), radius=18, outline="#8091A5", width=4, fill="#EEF4F8")
    draw.text((140, 2272), "Service Layer", font=font(27, True), fill="#17345C")
    services = [
        ("BmiCalculator", "+calculate()"),
        ("HealthJournalService", "+create() / +update()"),
        ("CalorieTargetService", "+calculate()"),
        ("MealService", "+createWithItems()"),
        ("NutritionSummaryService", "+refresh() / +weekly()"),
        ("FoodAnalysisService", "+analyze() / +confirm()"),
        ("FoodAnalysisProvider", "+analyze()"),
    ]
    x = 140
    service_widths = [360, 450, 390, 390, 440, 420, 420]
    for (svc, method), w in zip(services, service_widths):
        box = (x, 2330, x + w, 2425)
        draw.rounded_rectangle(box, radius=14, outline="#159A70", width=3, fill="white")
        draw.rounded_rectangle((x, 2330, x + w, 2372), radius=14, fill="#ECF8F3")
        draw.rectangle((x, 2355, x + w, 2373), fill="#ECF8F3")
        centered_text(draw, (x + 3, 2330, x + w - 3, 2372), svc, font(22, True), "#17345C")
        draw.line((x + 1, 2372, x + w - 1, 2372), fill="#8091A5", width=2)
        centered_text(draw, (x + 3, 2373, x + w - 3, 2425), method, font(20), "#26384D")
        x += w + 14
    img.save(path, dpi=(300, 300))


MODEL_DIAGRAMS = {
    "health": {
        "title": "HEALO Class Diagram - Personal Health Records",
        "classes": [
            ("User", ["id: bigint", "name: string", "email: string", "email_verified_at: timestamp?", "password: string", "role: string", "locale: string", "avatar_path: string?", "remember_token: string?", "created_at: timestamp", "updated_at: timestamp", "deleted_at: timestamp?"], ["isAdmin(): bool", "healthProfile(): HasOne", "bmiRecords(): HasMany", "healthJournals(): HasMany", "healthJournalEntries(): HasManyThrough", "nutritionProfile(): HasOne", "meals(): HasMany", "mealItems(): HasManyThrough", "nutritionDailySummaries(): HasMany", "foodAnalyses(): HasMany"]),
            ("HealthProfile", ["id: bigint", "user_id: bigint (unique, FK)", "height_cm: decimal?", "weight_kg: decimal?", "birth_date: date?", "gender: string?", "activity_level: string?", "health_goal: string?", "health_conditions: text? (encrypted)", "allergies: text? (encrypted)", "consented_at: timestamp?", "created_at: timestamp", "updated_at: timestamp"], ["user(): BelongsTo"]),
            ("BmiRecord", ["id: bigint", "user_id: bigint (FK)", "height_cm: decimal", "weight_kg: decimal", "bmi: decimal", "category: string", "measured_at: timestamp", "created_at: timestamp", "updated_at: timestamp"], ["user(): BelongsTo"]),
            ("HealthJournal", ["id: bigint", "user_id: bigint (FK)", "title: string", "journal_date: date", "mood: string?", "weight_kg: decimal?", "systolic: smallint?", "diastolic: smallint?", "sleep_hours: decimal?", "water_liters: decimal?", "exercise_minutes: smallint?", "created_at: timestamp", "updated_at: timestamp", "deleted_at: timestamp?"], ["user(): BelongsTo", "entries(): HasMany", "entryContent(type): ?string", "symptomList(): list<string>"]),
            ("HealthJournalEntry", ["id: bigint", "health_journal_id: bigint (FK)", "type: string", "content: text (encrypted)", "sort_order: smallint", "created_at: timestamp", "updated_at: timestamp"], ["journal(): BelongsTo"]),
            ("AuditLog", ["id: bigint", "actor_id: bigint? (FK)", "action: string", "subject_type: string?", "subject_id: bigint?", "safe_metadata: json?", "ip_hash: string?", "user_agent: string?", "created_at: timestamp"], ["actor(): BelongsTo", "subject(): MorphTo"]),
        ],
        "relations": "Relasi DB: User 1 — 0..1 HealthProfile; User 1 — 0..* BmiRecord / HealthJournal / AuditLog; HealthJournal 1 — 0..* HealthJournalEntry. AuditLog.actor_id boleh NULL.",
    },
    "nutrition": {
        "title": "HEALO Class Diagram - Nutrition and Food",
        "classes": [
            ("NutritionProfile", ["id: bigint", "user_id: bigint (unique, FK)", "daily_calorie_target: smallint", "activity_level: string", "goal: string", "diet_preference: string", "food_preferences: text? (encrypted)", "target_source: string", "calculated_at: timestamp?", "created_at: timestamp", "updated_at: timestamp"], ["user(): BelongsTo"]),
            ("Meal", ["id: bigint", "user_id: bigint (FK)", "meal_date: date", "meal_type: string", "notes: text? (encrypted)", "total_calories: decimal", "created_at: timestamp", "updated_at: timestamp", "deleted_at: timestamp?"], ["user(): BelongsTo", "items(): HasMany"]),
            ("MealItem", ["id: bigint", "meal_id: bigint (FK)", "food_name: string", "serving_size: decimal", "serving_unit: string", "calories: decimal", "protein_g: decimal", "carbohydrates_g: decimal", "fat_g: decimal", "source: string", "confidence: decimal?", "created_at: timestamp", "updated_at: timestamp"], ["meal(): BelongsTo"]),
            ("NutritionDailySummary", ["id: bigint", "user_id: bigint (FK)", "summary_date: date", "calorie_target: smallint", "calories_consumed: decimal", "calories_remaining: decimal", "meals_logged: smallint", "created_at: timestamp", "updated_at: timestamp"], ["user(): BelongsTo"]),
            ("FoodAnalysis", ["id: bigint", "user_id: bigint (FK)", "image_path: text? (encrypted)", "status: string", "result: text? (encrypted)", "confidence: decimal?", "provider: string?", "failure_code: text? (encrypted)", "analyzed_at: timestamp?", "confirmed_at: timestamp?", "expires_at: timestamp?", "created_at: timestamp", "updated_at: timestamp"], ["user(): BelongsTo"]),
            ("HealthyMenu", ["id: bigint", "name: string", "slug: string (unique)", "meal_type: string", "diet_preference: string", "calories: decimal", "protein_g: decimal", "carbohydrates_g: decimal", "fat_g: decimal", "ingredients: json", "preparation: text", "source: string", "attribution: string?", "active: boolean", "created_at: timestamp", "updated_at: timestamp"], ["# casts(): array"]),
        ],
        "relations": "Relasi DB: User 1 — 0..1 NutritionProfile; User 1 — 0..* Meal / NutritionDailySummary / FoodAnalysis; Meal 1 — 0..* MealItem. HealthyMenu adalah katalog tanpa foreign key ke User.",
    },
}


def create_model_diagram(path: Path, key: str):
    model = MODEL_DIAGRAMS[key]
    img = Image.new("RGB", (4000, 2720), "white")
    draw = ImageDraw.Draw(img)
    draw.text((2000, 38), model["title"], font=font(44, True), fill="#000000", anchor="ma")
    draw.text((2000, 100), "Atribut mengikuti kolom migration; method mengikuti model dan relasi Eloquent.", font=font(22), fill="#52677F", anchor="ma")
    positions = [(100, 160), (2050, 160), (100, 990), (2050, 990), (100, 1820), (2050, 1820)]
    for (name, attrs, methods), (x, y) in zip(model["classes"], positions):
        attr_size, method_size = (21, 17) if name == "User" else (25, 22)
        draw_class_box(draw, (x, y, x + 1840, y + 730), name, attrs, methods, "#17345C" if name == "User" else "#247A69", attr_size=attr_size, method_size=method_size)
    draw.rounded_rectangle((100, 2590, 3900, 2690), radius=14, outline="#8091A5", width=3, fill="#EEF4F8")
    centered_text(draw, (120, 2594, 3880, 2688), model["relations"], font(21), "#26384D", spacing=3)
    img.save(path, dpi=(300, 300))


CONTROLLER_CLASSES = [
    ("ProfileController", ["edit", "update", "destroy"]),
    ("HealthProfileController", ["edit", "update"]),
    ("BmiRecordController (API)", ["index", "store", "show", "destroy"]),
    ("HealthJournalController", ["index", "create", "store", "show", "edit", "update", "destroy"]),
    ("HealthJournalEntryController", ["store", "update", "destroy"]),
    ("NutritionProfileController", ["edit", "update"]),
    ("MealController", ["index", "create", "store", "show", "edit", "update", "destroy"]),
    ("MealItemController", ["store", "update", "destroy"]),
    ("NutritionSummaryController (API)", ["today", "weekly"]),
    ("FoodAnalysisController", ["create", "store", "show", "image", "confirm", "destroy"]),
    ("HealthyMenuController", ["index"]),
    ("Admin DashboardController", ["__invoke"]),
    ("LocaleController", ["update"]),
]


def create_controller_diagram(path: Path):
    img = Image.new("RGB", (4000, 2720), "white")
    draw = ImageDraw.Draw(img)
    draw.text((2000, 38), "HEALO Controller Classes and Actions", font=font(44, True), fill="#000000", anchor="ma")
    draw.text((2000, 100), "Nama method mengikuti action pada controller web dan API.", font=font(22), fill="#52677F", anchor="ma")
    cell_w, cell_h = 900, 540
    xs, ys = (100, 1090, 2080, 3070), (160, 760, 1360, 1960)
    for index, (name, methods) in enumerate(CONTROLLER_CLASSES):
        col, row = index % 4, index // 4
        x, y = xs[col], ys[row]
        box = (x, y, x + cell_w, y + cell_h)
        draw.rounded_rectangle(box, radius=18, outline="#8091A5", width=4, fill="white")
        draw.rounded_rectangle((x, y, x + cell_w, y + 76), radius=18, fill="#17345C")
        draw.rectangle((x, y + 50, x + cell_w, y + 78), fill="#17345C")
        centered_text(draw, (x + 5, y, x + cell_w - 5, y + 74), name, font(28, True), "#FFFFFF")
        for line, method in enumerate(methods):
            draw.text((x + 28, y + 104 + line * 46), f"+ {method}()", font=font(26), fill="#26384D")
    draw.rounded_rectangle((100, 2635, 3900, 2700), radius=12, outline="#8091A5", width=3, fill="#EEF4F8")
    centered_text(draw, (120, 2637, 3880, 2698), "Admin DashboardController saat ini menghitung jumlah user, user baru, dan audit event melalui __invoke().", font(21), "#26384D")
    img.save(path, dpi=(300, 300))


def create_combined_class_diagram(path: Path):
    """Render the implemented models and controller actions as one class overview."""
    classes = MODEL_DIAGRAMS["health"]["classes"] + MODEL_DIAGRAMS["nutrition"]["classes"]
    img = Image.new("RGB", (4000, 2670), "white")
    draw = ImageDraw.Draw(img)
    centered_text(draw, (0, 22, 4000, 95), "Class Diagram HEALO", font(48, True), "#111827")
    draw.text((720, 130), "Personal Health Records", font=font(28, True), fill="#159A70", anchor="ma")
    draw.text((2980, 130), "Nutrition and Food", font=font(28, True), fill="#159A70", anchor="ma")

    boxes = {}
    positions = [(90, 480), (1070, 480), (2050, 480), (3030, 480),
                 (90, 1040), (1070, 1040), (2050, 1040), (3030, 1040),
                 (90, 1600), (1070, 1600), (2050, 1600), (3030, 1600)]
    user = next(item for item in classes if item[0] == "User")
    ux1, uy1, ux2, uy2 = (1350, 135, 2650, 450)
    draw.rounded_rectangle((ux1, uy1, ux2, uy2), radius=20, outline="#8091A5", width=4, fill="white")
    draw.rounded_rectangle((ux1, uy1, ux2, uy1 + 58), radius=18, fill="#17345C")
    draw.rectangle((ux1, uy1 + 40, ux2, uy1 + 60), fill="#17345C")
    centered_text(draw, (ux1 + 5, uy1, ux2 - 5, uy1 + 58), "User", font(28, True), "#FFFFFF")
    draw.line((2000, uy1 + 60, 2000, uy2 - 8), fill="#8091A5", width=2)
    for idx, attr in enumerate(user[1]):
        draw.text((ux1 + 20, uy1 + 72 + idx * 18), f"- {attr}", font=font(16), fill="#26384D")
    for idx, method in enumerate(user[2]):
        draw.text((2018, uy1 + 72 + idx * 22), f"+ {method}", font=font(16), fill="#26384D")
    by_name = {item[0]: item for item in classes}
    ordered_names = ["HealthProfile", "BmiRecord", "NutritionProfile", "Meal",
                     "HealthJournal", "HealthJournalEntry", "NutritionDailySummary", "MealItem",
                     "AuditLog", "FoodAnalysis", "HealthyMenu"]
    for item, (x, y) in zip([by_name[name] for name in ordered_names], positions):
        name, attrs, methods = item
        box = (x, y, x + 880, y + 520)
        boxes[name] = box
        attr_size, method_size = (16, 13) if name == "HealthJournal" else (19, 17)
        draw_class_box(draw, box, name, attrs, methods, "#247A69", attr_size=attr_size, method_size=method_size)

    # Keep the visible relationship set readable; FK and ownership multiplicities
    # for every user-owned record are spelled out in the relation band below.
    def connector(start, end, label, label_at):
        draw.line((start, end), fill="#718096", width=4)
        draw.text(label_at, label, font=font(17, True), fill="#52677F")

    draw.line(((ux1 + ux2) // 2, uy2, (ux1 + ux2) // 2, 465), fill="#718096", width=3)
    draw.line((530, 465, 3470, 465), fill="#718096", width=3)
    for target in ("HealthProfile", "BmiRecord", "NutritionProfile", "Meal"):
        box = boxes[target]
        tx = (box[0] + box[2]) // 2
        draw.line((tx, 465, tx, box[1]), fill="#718096", width=3)
        draw.text((tx + 5, 466), "1 / 0..1" if target in {"HealthProfile", "NutritionProfile"} else "1 / 0..*", font=font(10, True), fill="#52677F")

    j = boxes["HealthJournal"]
    e = boxes["HealthJournalEntry"]
    connector((j[2], (j[1] + j[3]) // 2), (e[0], (e[1] + e[3]) // 2), "1      0..*", (j[2] + 7, j[1] + 220))
    meal = boxes["Meal"]
    mi = boxes["MealItem"]
    meal_x = (meal[0] + meal[2]) // 2
    draw.line((meal_x, meal[3], meal_x, mi[1]), fill="#718096", width=4)
    draw.text((meal_x + 12, meal[3] + 5), "1 / 0..*", font=font(12, True), fill="#52677F")

    draw.rounded_rectangle((90, 2140, 3910, 2300), radius=18, outline="#8091A5", width=3, fill="#EEF4F8")
    centered_text(draw, (115, 2148, 3885, 2195), "Relasi database dan multiplicity", font(22, True), "#17345C")
    centered_text(draw, (130, 2192, 3870, 2290),
                  "User 1—0..1 HealthProfile / NutritionProfile; User 1—0..* BmiRecord, HealthJournal, AuditLog, Meal, NutritionDailySummary, FoodAnalysis.  "
                  "HealthJournal 1—0..* HealthJournalEntry; Meal 1—0..* MealItem. AuditLog.actor_id nullable; HealthyMenu adalah katalog tanpa FK User.",
                  font(18), "#26384D", spacing=4)

    draw.rounded_rectangle((90, 2330, 3910, 2635), radius=18, outline="#8091A5", width=3, fill="white")
    draw.text((130, 2338), "Controller dan method yang tersedia", font=font(23, True), fill="#17345C")
    groups = [
        ("Akun & kesehatan", "ProfileController: edit, update, destroy  |  HealthProfileController: edit, update\nBmiRecordController: index, store, show, destroy  |  HealthJournalController: index, create, store, show, edit, update, destroy\nHealthJournalEntryController: store, update, destroy  |  LocaleController: update"),
        ("Nutrisi & makanan", "NutritionProfileController: edit, update  |  MealController: index, create, store, show, edit, update, destroy\nMealItemController: store, update, destroy  |  NutritionSummaryController: today, weekly\nFoodAnalysisController: create, store, show, image, confirm, destroy  |  HealthyMenuController: index"),
        ("Admin", "AdminDashboardController: __invoke (ringkasan jumlah user, user baru, audit event)"),
    ]
    gx = (130, 1410, 2690)
    gw = 1170
    for (title, body), x in zip(groups, gx):
        draw.rounded_rectangle((x, 2380, x + gw, 2605), radius=14, outline="#159A70", width=3, fill="#ECF8F3")
        draw.text((x + 22, 2395), title, font=font(19, True), fill="#17345C")
        draw.multiline_text((x + 22, 2430), body, font=font(18), fill="#26384D", spacing=9)
    img.save(path, dpi=(300, 300))


def create_portrait_class_diagram(path: Path):
    """Render the complete class model in a portrait-page-friendly, larger-text layout."""
    classes = MODEL_DIAGRAMS["health"]["classes"] + MODEL_DIAGRAMS["nutrition"]["classes"]
    img = Image.new("RGB", (4000, 3600), "white")
    draw = ImageDraw.Draw(img)
    centered_text(draw, (0, 24, 4000, 100), "Class Diagram HEALO", font(48, True), "#111827")
    draw.text((720, 125), "Personal Health Records", font=font(30, True), fill="#159A70", anchor="ma")
    draw.text((2980, 125), "Nutrition and Food", font=font(30, True), fill="#159A70", anchor="ma")

    by_name = {item[0]: item for item in classes}
    ordered_names = ["HealthProfile", "BmiRecord", "NutritionProfile", "Meal",
                     "HealthJournal", "HealthJournalEntry", "NutritionDailySummary", "MealItem",
                     "AuditLog", "FoodAnalysis", "HealthyMenu"]
    positions = [(90, 570), (1070, 570), (2050, 570), (3030, 570),
                 (90, 1280), (1070, 1280), (2050, 1280), (3030, 1280),
                 (90, 1990), (1070, 1990), (2050, 1990)]
    boxes = {}

    user = by_name["User"]
    ux1, uy1, ux2, uy2 = (1350, 130, 2650, 520)
    draw.rounded_rectangle((ux1, uy1, ux2, uy2), radius=20, outline="#8091A5", width=4, fill="white")
    draw.rounded_rectangle((ux1, uy1, ux2, uy1 + 62), radius=18, fill="#17345C")
    draw.rectangle((ux1, uy1 + 42, ux2, uy1 + 64), fill="#17345C")
    centered_text(draw, (ux1 + 5, uy1, ux2 - 5, uy1 + 62), "User", font(30, True), "#FFFFFF")
    draw.line((2000, uy1 + 64, 2000, uy2 - 10), fill="#8091A5", width=2)
    for idx, attr in enumerate(user[1]):
        draw.text((ux1 + 20, uy1 + 82 + idx * 24), f"- {attr}", font=font(19), fill="#26384D")
    for idx, method in enumerate(user[2]):
        draw.text((2018, uy1 + 82 + idx * 26), f"+ {method}", font=font(19), fill="#26384D")

    for name, (x, y) in zip(ordered_names, positions):
        _, attrs, methods = by_name[name]
        box = (x, y, x + 880, y + (800 if name == "HealthyMenu" else 670))
        boxes[name] = box
        sizes = (22, 19) if name == "HealthJournal" else ((22, 20) if name == "HealthyMenu" else (28, 21))
        draw_class_box(draw, box, name, attrs, methods, "#247A69", attr_size=sizes[0], method_size=sizes[1])

    # User ownership associations share a short bus above the first model row.
    draw.line((2000, uy2, 2000, 548), fill="#718096", width=3)
    draw.line((530, 548, 3470, 548), fill="#718096", width=3)
    for name in ("HealthProfile", "BmiRecord", "NutritionProfile", "Meal"):
        box = boxes[name]
        x = (box[0] + box[2]) // 2
        draw.line((x, 548, x, box[1]), fill="#718096", width=3)
        draw.text((x + 5, 550), "1 / 0..1" if name in {"HealthProfile", "NutritionProfile"} else "1 / 0..*",
                  font=font(12, True), fill="#52677F")

    journal, entry = boxes["HealthJournal"], boxes["HealthJournalEntry"]
    draw.line((journal[2], (journal[1] + journal[3]) // 2,
               entry[0], (entry[1] + entry[3]) // 2), fill="#718096", width=4)
    draw.text((journal[2] + 8, journal[1] + 285), "1    0..*", font=font(18, True), fill="#52677F")
    meal, meal_item = boxes["Meal"], boxes["MealItem"]
    meal_x = (meal[0] + meal[2]) // 2
    draw.line((meal_x, meal[3], meal_x, meal_item[1]), fill="#718096", width=4)
    draw.text((meal_x + 12, meal[3] + 6), "1 / 0..*", font=font(15, True), fill="#52677F")

    draw.rounded_rectangle((90, 2820, 3910, 2970), radius=18, outline="#8091A5", width=3, fill="#EEF4F8")
    centered_text(draw, (115, 2825, 3885, 2870), "Relasi database dan multiplicity", font(24, True), "#17345C")
    centered_text(draw, (130, 2870, 3870, 2960),
                  "User 1—0..1 HealthProfile / NutritionProfile; User 1—0..* BmiRecord, HealthJournal, AuditLog, Meal, NutritionDailySummary, FoodAnalysis. "
                  "HealthJournal 1—0..* HealthJournalEntry; Meal 1—0..* MealItem. AuditLog.actor_id nullable; HealthyMenu tidak memiliki FK User.",
                  font(20), "#26384D", spacing=4)

    draw.rounded_rectangle((90, 3000, 3910, 3570), radius=18, outline="#8091A5", width=3, fill="white")
    draw.text((130, 3010), "Controller dan method yang tersedia", font=font(26, True), fill="#17345C")
    groups = [
        ("Akun & kesehatan", "ProfileController: edit, update, destroy\nHealthProfileController: edit, update\nBmiRecordController: index, store, show, destroy\nHealthJournalController: index, create, store, show, edit, update, destroy\nHealthJournalEntryController: store, update, destroy\nLocaleController: update"),
        ("Nutrisi & makanan", "NutritionProfileController: edit, update\nMealController: index, create, store, show, edit, update, destroy\nMealItemController: store, update, destroy\nNutritionSummaryController: today, weekly\nFoodAnalysisController: create, store, show, image, confirm, destroy\nHealthyMenuController: index"),
        ("Admin", "AdminDashboardController: __invoke\nDashboard metrics: users, new users, audit events"),
    ]
    for (title, body), x in zip(groups, (130, 1410, 2690)):
        draw.rounded_rectangle((x, 3060, x + 1170, 3540), radius=14, outline="#159A70", width=3, fill="#ECF8F3")
        draw.text((x + 22, 3080), title, font=font(23, True), fill="#17345C")
        draw.multiline_text((x + 22, 3125), body, font=font(22), fill="#26384D", spacing=9)
    img.save(path, dpi=(300, 300))


def set_cell_shading(cell, fill):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = tc_pr.find(qn("w:shd"))
    if shd is None:
        shd = OxmlElement("w:shd")
        tc_pr.append(shd)
    shd.set(qn("w:fill"), fill)


def set_cell_margins(cell, top=90, start=110, bottom=90, end=110):
    tc = cell._tc
    tc_pr = tc.get_or_add_tcPr()
    tc_mar = tc_pr.first_child_found_in("w:tcMar")
    if tc_mar is None:
        tc_mar = OxmlElement("w:tcMar")
        tc_pr.append(tc_mar)
    for m, v in (("top", top), ("start", start), ("bottom", bottom), ("end", end)):
        node = tc_mar.find(qn(f"w:{m}"))
        if node is None:
            node = OxmlElement(f"w:{m}")
            tc_mar.append(node)
        node.set(qn("w:w"), str(v))
        node.set(qn("w:type"), "dxa")


def set_table_borders(table):
    tbl_pr = table._tbl.tblPr
    borders = tbl_pr.first_child_found_in("w:tblBorders")
    if borders is None:
        borders = OxmlElement("w:tblBorders")
        tbl_pr.append(borders)
    for edge in ("top", "left", "bottom", "right", "insideH", "insideV"):
        tag = "start" if edge == "left" else "end" if edge == "right" else edge
        node = OxmlElement(f"w:{tag}")
        node.set(qn("w:val"), "single")
        node.set(qn("w:sz"), "6")
        node.set(qn("w:space"), "0")
        node.set(qn("w:color"), LIGHT_GRAY)
        borders.append(node)


def set_repeat_table_header(row):
    tr_pr = row._tr.get_or_add_trPr()
    tbl_header = OxmlElement("w:tblHeader")
    tbl_header.set(qn("w:val"), "true")
    tr_pr.append(tbl_header)


def set_row_cant_split(row):
    tr_pr = row._tr.get_or_add_trPr()
    cant_split = OxmlElement("w:cantSplit")
    tr_pr.append(cant_split)


def add_page_number(paragraph):
    paragraph.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = paragraph.add_run()
    fld_char1 = OxmlElement("w:fldChar")
    fld_char1.set(qn("w:fldCharType"), "begin")
    instr = OxmlElement("w:instrText")
    instr.set(qn("xml:space"), "preserve")
    instr.text = " PAGE "
    fld_char2 = OxmlElement("w:fldChar")
    fld_char2.set(qn("w:fldCharType"), "end")
    run._r.extend([fld_char1, instr, fld_char2])


def add_inline_markdown(paragraph, text, base_size=10.5, color=BLACK):
    text = clean_text(text)
    token_re = re.compile(r"(\*\*.+?\*\*|`.+?`|\*[^*]+?\*)")
    pos = 0
    for match in token_re.finditer(text):
        if match.start() > pos:
            run = paragraph.add_run(text[pos:match.start()])
            style_run(run, base_size, color=color)
        token = match.group(0)
        if token.startswith("**"):
            run = paragraph.add_run(token[2:-2])
            style_run(run, base_size, bold=True, color=color)
        elif token.startswith("`"):
            run = paragraph.add_run(token[1:-1])
            style_run(run, max(base_size - 0.5, 8), name="Consolas", color="26384D")
        else:
            run = paragraph.add_run(token[1:-1])
            style_run(run, base_size, italic=True, color=color)
        pos = match.end()
    if pos < len(text):
        run = paragraph.add_run(text[pos:])
        style_run(run, base_size, color=color)


def style_run(run, size, bold=False, italic=False, name="Arial", color=BLACK):
    run.font.name = name
    run._element.get_or_add_rPr().rFonts.set(qn("w:ascii"), name)
    run._element.get_or_add_rPr().rFonts.set(qn("w:hAnsi"), name)
    run.font.size = Pt(size)
    run.bold = bold
    run.italic = italic
    run.font.color.rgb = RGBColor.from_string(color)


def add_table(doc, rows):
    cols = len(rows[0])
    wide_table = cols >= 6
    if wide_table:
        add_landscape_section(doc)
    table = doc.add_table(rows=len(rows), cols=cols)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = False
    table.style = "Table Grid"
    set_table_borders(table)
    set_repeat_table_header(table.rows[0])
    section = doc.sections[-1]
    available = section.page_width - section.left_margin - section.right_margin
    max_lens = []
    for c in range(cols):
        max_lens.append(max(8, min(70, max(len(clean_text(row[c])) for row in rows))))
    if clean_text(rows[0][0]).strip().lower() == "id":
        max_lens[0] = max(max_lens[0], 18)
    total = sum(max_lens)
    widths = [available * length / total for length in max_lens]
    for c, width in enumerate(widths):
        for row in table.rows:
            row.cells[c].width = width
    for r_idx, row in enumerate(table.rows):
        set_row_cant_split(row)
        for c_idx, cell in enumerate(row.cells):
            cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.CENTER
            set_cell_margins(cell)
            set_cell_shading(cell, NAVY if r_idx == 0 else (PALE_BLUE if r_idx % 2 == 0 else WHITE))
            p = cell.paragraphs[0]
            p.paragraph_format.space_after = Pt(0)
            p.paragraph_format.line_spacing = 1.05
            if r_idx == 0:
                p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            elif max_lens[c_idx] <= 12:
                p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            add_inline_markdown(p, rows[r_idx][c_idx], 8.5 if cols >= 5 else 9, WHITE if r_idx == 0 else BLACK)
            if r_idx == 0:
                for run in p.runs:
                    run.bold = True
    if wide_table:
        add_portrait_section(doc, continuous=True)
    else:
        after = doc.add_paragraph()
        after.paragraph_format.space_after = Pt(2)
    return table


def configure_section(section, landscape=False):
    if landscape:
        section.orientation = WD_ORIENT.LANDSCAPE
        section.page_width = Inches(11)
        section.page_height = Inches(8.5)
        section.left_margin = Inches(0.65)
        section.right_margin = Inches(0.65)
        section.top_margin = Inches(0.6)
        section.bottom_margin = Inches(0.6)
    else:
        section.orientation = WD_ORIENT.PORTRAIT
        section.page_width = Inches(8.5)
        section.page_height = Inches(11)
        section.left_margin = Inches(0.75)
        section.right_margin = Inches(0.75)
        section.top_margin = Inches(0.7)
        section.bottom_margin = Inches(0.7)
    section.header_distance = Inches(0.3)
    section.footer_distance = Inches(0.3)


def add_landscape_section(doc):
    section = doc.add_section(WD_SECTION.NEW_PAGE)
    configure_section(section, landscape=True)
    section.header.is_linked_to_previous = True
    section.footer.is_linked_to_previous = True
    return section


def add_portrait_section(doc, continuous=False):
    section = doc.add_section(WD_SECTION.CONTINUOUS if continuous else WD_SECTION.NEW_PAGE)
    configure_section(section, landscape=False)
    section.header.is_linked_to_previous = True
    section.footer.is_linked_to_previous = True
    return section


def add_figure(doc, image_path, caption, alt_text, width_inches):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.space_before = Pt(5)
    p.paragraph_format.space_after = Pt(4)
    shape = p.add_run().add_picture(str(image_path), width=Inches(width_inches))
    doc_pr = shape._inline.docPr
    doc_pr.set("descr", alt_text)
    cap = doc.add_paragraph(style="Caption")
    cap.alignment = WD_ALIGN_PARAGRAPH.CENTER
    cap.paragraph_format.keep_with_next = False
    run = cap.add_run(caption)
    style_run(run, 9.5, italic=True, color=TEXT_GRAY)


def style_document(doc):
    styles = doc.styles
    normal = styles["Normal"]
    normal.font.name = "Arial"
    normal._element.rPr.rFonts.set(qn("w:ascii"), "Arial")
    normal._element.rPr.rFonts.set(qn("w:hAnsi"), "Arial")
    normal.font.size = Pt(10.5)
    normal.font.color.rgb = RGBColor.from_string(BLACK)
    normal.paragraph_format.space_after = Pt(6)
    normal.paragraph_format.line_spacing = 1.12
    for name, size, before, after in [
        ("Title", 24, 0, 12),
        ("Heading 1", 17, 12, 8),
        ("Heading 2", 14, 10, 6),
        ("Heading 3", 12, 8, 5),
        ("Heading 4", 10.5, 6, 4),
    ]:
        st = styles[name]
        st.font.name = "Arial"
        st._element.rPr.rFonts.set(qn("w:ascii"), "Arial")
        st._element.rPr.rFonts.set(qn("w:hAnsi"), "Arial")
        st.font.size = Pt(size)
        st.font.bold = True
        st.font.color.rgb = RGBColor.from_string(BLACK)
        st.paragraph_format.space_before = Pt(before)
        st.paragraph_format.space_after = Pt(after)
        st.paragraph_format.keep_with_next = True
    styles["Heading 1"].paragraph_format.page_break_before = True
    caption = styles["Caption"]
    caption.font.name = "Arial"
    caption.font.size = Pt(9.5)
    caption.font.color.rgb = RGBColor.from_string(TEXT_GRAY)


def add_cover(doc):
    p = doc.add_paragraph()
    p.paragraph_format.space_after = Pt(70)
    brand = doc.add_paragraph()
    brand.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = brand.add_run("HEALO")
    style_run(r, 18, bold=True, color=GREEN)
    brand.paragraph_format.space_after = Pt(30)
    title = doc.add_paragraph(style="Title")
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    title.add_run("Analisis Produk dan Perencanaan Pengembangan")
    title.paragraph_format.space_after = Pt(12)
    subtitle = doc.add_paragraph()
    subtitle.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = subtitle.add_run("Project Charter  Product Backlog  Sprint Planning  Model Sistem")
    style_run(r, 12, color=TEXT_GRAY)
    subtitle.paragraph_format.space_after = Pt(35)
    scope = doc.add_paragraph()
    scope.alignment = WD_ALIGN_PARAGRAPH.CENTER
    add_inline_markdown(scope, "Ruang Lingkup: Personal Health Records dan Nutrition & Food", 11, NAVY)
    scope.paragraph_format.space_after = Pt(170)
    date = doc.add_paragraph()
    date.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r = date.add_run("3 November 2026")
    style_run(r, 10.5, color=TEXT_GRAY)
    doc.add_page_break()


def add_static_contents(doc):
    p = doc.add_paragraph("Daftar Isi", style="Heading 1")
    p.paragraph_format.page_break_before = False
    items = [
        "A  Product Discovery dan Project Charter",
        "B  Kebutuhan Produk",
        "C  Perencanaan Satu Sprint",
        "D  Model Analisis dan Desain Sistem",
        "E  Ringkasan Jawaban",
    ]
    for item in items:
        p = doc.add_paragraph(style="List Bullet")
        add_inline_markdown(p, item, 11)
        p.paragraph_format.space_after = Pt(5)
    doc.add_page_break()


def build_docx():
    QA.mkdir(parents=True, exist_ok=True)
    DIAGRAMS.mkdir(parents=True, exist_ok=True)
    OUT.parent.mkdir(parents=True, exist_ok=True)
    create_use_case_diagram(USECASE_PNG)
    create_combined_class_diagram(CLASS_PNG)
    create_portrait_class_diagram(PDF_CLASS_PNG)

    doc = Document()
    configure_section(doc.sections[0], landscape=False)
    doc.sections[0].different_first_page_header_footer = True
    style_document(doc)
    doc.core_properties.title = "Analisis Produk dan Perencanaan Pengembangan HEALO"
    doc.core_properties.subject = "Project Charter Product Backlog Sprint Planning dan Model Sistem"
    doc.core_properties.author = "HEALO"
    doc.core_properties.keywords = "HEALO, product discovery, project charter, product backlog, sprint, UML"

    header = doc.sections[0].header
    hp = header.paragraphs[0]
    hp.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    r = hp.add_run("HEALO  |  Analisis Produk dan Model Sistem")
    style_run(r, 8.5, color=TEXT_GRAY)
    add_page_number(doc.sections[0].footer.paragraphs[0])

    add_cover(doc)
    add_static_contents(doc)

    lines = SOURCE.read_text(encoding="utf-8").splitlines()
    i = 0
    first_h1_skipped = False
    in_landscape = False
    current_heading = ""
    while i < len(lines):
        raw = lines[i]
        line = raw.rstrip()
        if not line.strip() or line.strip() == "---":
            i += 1
            continue

        if line.startswith("|") and i + 1 < len(lines) and re.match(r"^\|?\s*:?-+", lines[i + 1].strip()):
            rows = []
            while i < len(lines) and lines[i].strip().startswith("|"):
                parts = [clean_text(x.strip()) for x in lines[i].strip().strip("|").split("|")]
                rows.append(parts)
                i += 1
            if len(rows) >= 2:
                rows.pop(1)
            add_table(doc, rows)
            continue

        if line.startswith("#"):
            level = len(line) - len(line.lstrip("#"))
            title = clean_text(line[level:].strip())
            if level == 1 and not first_h1_skipped:
                first_h1_skipped = True
                i += 1
                continue
            if title in {"2. Use Case Diagram", "4. Class Diagram"}:
                if not in_landscape:
                    add_landscape_section(doc)
                    in_landscape = True
            elif in_landscape:
                add_portrait_section(doc)
                in_landscape = False
            current_heading = title
            style_name = f"Heading {min(level, 4)}"
            p = doc.add_paragraph(title, style=style_name)
            if level == 1 and p.paragraph_format.page_break_before is None:
                p.paragraph_format.page_break_before = True
            i += 1
            continue

        if line.startswith("!["):
            image_target = re.search(r"\(([^)]+)\)", line)
            if image_target:
                image_path = ROOT / "docs/product-planning" / image_target.group(1)
                image_name = image_path.name
                figure_map = {
                    USECASE_PNG.name: ("Gambar 1  Use Case Diagram HEALO", "Upload foto merupakan bagian wajib UC-09; konfirmasi hasil merupakan pilihan setelah review dan User dapat membatalkan tanpa membuat Meal atau MealItem."),
                    CLASS_PNG.name: ("Gambar 2  Class Diagram HEALO", "Diagram gabungan model HEALO dengan atribut migration, method model, relasi, dan action controller."),
                }
                if image_name in figure_map:
                    caption, alt_text = figure_map[image_name]
                    add_figure(doc, image_path, caption, alt_text, 9.45)
            i += 1
            continue

        if line.startswith("```plantuml"):
            i += 1
            code = []
            while i < len(lines) and not lines[i].startswith("```"):
                code.append(lines[i])
                i += 1
            i += 1
            continue

        if line.startswith("Source diagram PlantUML") or line.startswith("Source lengkap PlantUML"):
            i += 1
            continue

        if line.startswith(">"):
            p = doc.add_paragraph()
            p.paragraph_format.left_indent = Inches(0.35)
            p.paragraph_format.right_indent = Inches(0.25)
            p.paragraph_format.space_before = Pt(4)
            p.paragraph_format.space_after = Pt(8)
            add_inline_markdown(p, line.lstrip("> "), 10.5, NAVY)
            for run in p.runs:
                run.italic = True
            i += 1
            continue

        ordered = re.match(r"^(\d+)\.\s+(.*)$", line)
        if ordered:
            p = doc.add_paragraph()
            p.paragraph_format.left_indent = Inches(0.3)
            p.paragraph_format.first_line_indent = Inches(-0.3)
            number_run = p.add_run(f"{ordered.group(1)}. ")
            style_run(number_run, 10.5)
            add_inline_markdown(p, ordered.group(2), 10.5)
            p.paragraph_format.space_after = Pt(3)
            i += 1
            continue

        if line.startswith("- "):
            p = doc.add_paragraph(style="List Bullet")
            add_inline_markdown(p, line[2:], 10.5)
            p.paragraph_format.space_after = Pt(3)
            i += 1
            continue

        p = doc.add_paragraph()
        add_inline_markdown(p, line, 10.5)
        i += 1

    if in_landscape:
        add_portrait_section(doc)
    doc.save(OUT)


if __name__ == "__main__":
    build_docx()
    print(OUT)
    print(USECASE_PNG)
    print(CLASS_PNG)
