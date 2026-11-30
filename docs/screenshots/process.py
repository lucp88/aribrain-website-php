"""
Turn the raw captures from capture.py into the WebP images the website uses.

    <ari-core>/.venv/bin/python process.py <capture outdir> ../../assets/images/app

Full windows are scaled to 2000 px wide; panels are cropped using the widget
positions capture.py stored next to each PNG (captures are at 2x, see S).
"""
import json, os, sys
from PIL import Image
SRC, DST = sys.argv[1], sys.argv[2]
os.makedirs(DST, exist_ok=True)
S = 2  # device pixel ratio of the captures

def load(name):
    return Image.open(os.path.join(SRC, name + ".png")).convert("RGB")

def rects(name):
    return json.load(open(os.path.join(SRC, name + ".json")))

def save(img, out, width=None, q=82):
    if width and img.width > width:
        img = img.resize((width, round(img.height * width / img.width)), Image.LANCZOS)
    p = os.path.join(DST, out + ".webp")
    img.save(p, "WEBP", quality=q, method=6)
    print(f"{out:28s} {img.width}x{img.height} {os.path.getsize(p)//1024} KB")

def crop(img, x, y, w, h, pad=0):
    return img.crop((max(0, (x - pad) * S), max(0, (y - pad) * S),
                     min(img.width, (x + w + pad) * S), min(img.height, (y + h + pad) * S)))

# Full windows
for src, out in [("03a-gradient-map", "main-gradient-map"), ("03-main-whole-brain", "main-whole-brain"),
                 ("04-main-cluster", "main-cluster-analysis"), ("08-roi-heatmap", "main-roi-heatmap")]:
    save(load(src), out, 2000)

# Start screens (window is 1400x820 logical)
save(crop(load("01-landing"), 480, 240, 440, 340), "start-landing", 900)
save(crop(load("02-new-project"), 330, 220, 740, 380), "start-new-project", 1480)

m = load("04-main-cluster"); r = rects("04-main-cluster")
save(crop(m, 0, 0, 230, 410), "panel-sidebar", 460)
save(crop(m, 230, 0, 798, 1020), "panel-views", 1000)
save(crop(m, *r["view3d"], pad=4), "panel-3d-viewer", 800)
save(crop(m, *r["tabs"], pad=6), "panel-cluster-table", 1400)
save(crop(m, *r["workstation"], pad=6), "panel-work-station", 1400)
save(crop(m, 1036, 808, 789, 212), "panel-message-log", 1400)
save(crop(m, 230, 870, 798, 150), "panel-view-controls", 1400)

g = load("03a-gradient-map"); rg = rects("03a-gradient-map")
save(crop(g, *rg["tabs"], pad=6), "panel-whole-brain-tab", 1400)

for src, out in [("05-roi-empty", "panel-roi-empty"), ("07-roi-results", "panel-roi-table"),
                 ("09-save-export", "panel-save-export")]:
    i = load(src); ri = rects(src)
    save(crop(i, *ri["tabs"], pad=6), out, 1400)
h = load("08-roi-heatmap")
save(crop(h, 230, 0, 798, 868), "views-roi-heatmap", 1000)
a = load("06-roi-atlas-loaded")
save(crop(a, 230, 0, 798, 868), "views-roi-atlas", 1000)
