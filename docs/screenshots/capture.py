"""
Drive ARIbrain through its main screens and save raw screenshots (PNG + JSON
with panel positions) for the website. See README.md in this folder.

    <ari-core>/.venv/bin/python capture.py <outdir>

Uses the demo z-map and the AAL2 atlas that ship with ari-core. Nothing in the
ari-core repo is changed; the script only calls the app's code. The windows
appear on screen while it runs (about a minute); don't click in them.
"""
import os
import sys
import time

OUT = os.path.abspath(sys.argv[1] if len(sys.argv) > 1 else "out")
os.makedirs(OUT, exist_ok=True)

import qdarktheme
from PyQt5.QtCore import QTimer, Qt
from PyQt5.QtGui import QIcon
from PyQt5.QtWidgets import QApplication, QFileDialog, QMessageBox

from ari_application import get_package_dir
from ari_application import main as ari_main
from ari_application.ui.start_window import StartWindow

PKG = get_package_dir()
DEMO = os.path.join(PKG, "public", "demo_data", "z.nii")
ATLAS = os.path.join(PKG, "public", "atlases", "AAL2", "AAL2.nii")
W, H = 1680, 1020

if hasattr(ari_main, "_set_default_gl_format"):
    ari_main._set_default_gl_format()  # needed for the 3D viewer with pyvistaqt >= 0.13
app = QApplication(sys.argv)
qdarktheme.setup_theme("dark")
app.setWindowIcon(QIcon(os.path.join(PKG, "public", "logo.jpg")))

# Answer file dialogs and yes/no prompts without user input.
_next_file = {"path": ""}
QFileDialog.getOpenFileName = staticmethod(lambda *a, **k: (_next_file["path"], ""))
QMessageBox.question = staticmethod(lambda *a, **k: QMessageBox.Yes)


def settle(ms=600):
    end = time.time() + ms / 1000
    while time.time() < end:
        app.processEvents()
        time.sleep(0.02)


HOME = os.path.expanduser("~")
REPO = os.path.dirname(PKG)


def tidy_log():
    """Keep personal paths out of published screenshots."""
    bn = state.get("bn")
    if not bn:
        return
    te = bn.message_box.message_text
    html = te.toHtml()
    new = html.replace(REPO, "~/ari-core").replace(HOME, "~")
    if new != html:
        te.setHtml(new)
        te.verticalScrollBar().setValue(te.verticalScrollBar().maximum())


def paint_3d(widget, pm):
    """widget.grab() leaves the OpenGL 3D viewer blank: paint a VTK render in."""
    bn = state.get("bn")
    if not bn or widget is not bn:
        return
    v = bn.threeDviewer.cluster_3d_view
    if not v.isVisible():
        return
    top_left = v.mapTo(bn, v.rect().topLeft())
    import numpy as np
    from PyQt5.QtGui import QImage, QPainter
    from PyQt5.QtCore import QRect
    v.render()
    img = np.ascontiguousarray(v.screenshot(None, return_img=True))
    h, w = img.shape[:2]
    qimg = QImage(img.data, w, h, 3 * w, QImage.Format_RGB888).copy()
    p = QPainter(pm)
    p.drawImage(QRect(top_left, v.size()), qimg)
    p.end()


def shot(widget, name):
    settle(400)
    tidy_log()
    settle(200)
    pm = widget.grab()
    try:
        paint_3d(widget, pm)
    except Exception:
        import traceback; traceback.print_exc()
    path = os.path.join(OUT, name + ".png")
    pm.save(path)
    # Also grab the real screen pixels (includes OpenGL content).
    bn = state.get("bn")
    if bn is not None and widget is bn:
        import json
        rects = {}
        for key, w in {
            "tabs": bn.initiate_tabs.tab_widget,
            "workstation": getattr(bn.cluster_ws, "work_station_container", None),
            "log": bn.message_box,
            "view3d": bn.threeDviewer.cluster_3d_view,
        }.items():
            if w is not None and w.isVisible():
                tl = w.mapTo(bn, w.rect().topLeft())
                rects[key] = [tl.x(), tl.y(), w.width(), w.height()]
        rects["window"] = [0, 0, bn.width(), bn.height()]
        json.dump(rects, open(os.path.join(OUT, name + ".json"), "w"))
    print("saved", name, pm.width(), pm.height(), flush=True)


steps = []


def step(fn):
    steps.append(fn)
    return fn


state = {}


@step
def landing():
    sw = StartWindow()
    sw.resize(1400, 820)
    sw.show()
    state["sw"] = sw
    settle(800)
    shot(sw, "01-landing")


@step
def setup_form():
    sw = state["sw"]
    sw.open_new_project()
    settle(300)
    sw.file_input.setText(DEMO)
    import nibabel as nib
    sw.display_orthogonal_views(nib.load(DEMO))
    sw.update_menu_selection(DEMO)
    if sw.file_type_combo.currentText() != "z-map":
        sw.file_type_combo.setCurrentText("z-map")
        sw.file_type = "z"
    sw.background_combo.setCurrentText("MNI Template T1")
    settle(500)
    shot(sw, "02-new-project")


@step
def run_ari():
    sw = state["sw"]
    # Same as StartWindow.next_button_pressed, but with a fixed window size.
    from ari_application.ui.main_window import BrainNav
    start_input = {
        "data_dir": DEMO, "map_type": "z-map", "file_type": "z", "tdf": None,
        "template_dir": os.path.join(PKG, "public", "templates"),
        "template_mask_fp": os.path.join(PKG, "public", "template_masks", "mni_template_icbm152_inmask.nii"),
        "show_template": "mni_icbm152_t1.nii",
    }
    bn = BrainNav(start_input)
    state["bn"] = bn
    bn.showNormal()
    bn.setGeometry(40, 60, W, H)
    sw.close()
    settle(500)
    bn.ARI.runARI()
    settle(2500)
    # Put the crosshair on a peak (voxel 46, 72, 60) instead of the volume centre.
    key = (bn.file_nr, bn.file_nr_template)
    x, y, z = bn.aligned_statMapInfo[key]['inverse_mapped_matrix_F'][46, 72, 60]
    bn.sagittal_slice, bn.coronal_slice, bn.axial_slice = x, y, z
    bn.orth_view_update.update_slices()
    bn.orth_view_update.update_crosshairs()
    bn.metrics.show_metrics()
    bn.UIHelp.update_ui_xyz()
    settle(1500)
    shot(bn, "03a-gradient-map")
    bn.WBTing.reset_button2.click()
    settle(500)
    bn.setGeometry(40, 60, W, H)
    settle(1000)
    shot(bn, "03-main-whole-brain")


@step
def cluster_tab():
    bn = state["bn"]
    tabs = bn.initiate_tabs.tab_widget
    tabs.setCurrentIndex(1)
    settle(500)
    tw = bn.initiate_tabs.table_widget
    # Pick the largest cluster.
    df = bn.fileInfo[bn.file_nr]["tblARI_df"]
    print(df.head(12).to_string(), flush=True)
    row = int(os.environ.get("CLUSTER_ROW", "2"))
    tw.selectRow(row)
    tw.setCurrentCell(row, 0)
    bn.tblARI.on_row_selected()
    settle(2500)
    shot(bn, "04-main-cluster")
    shot(bn.initiate_tabs.tab_widget, "c-cluster-table")
    ws = getattr(bn.cluster_ws, "work_station_container", None)
    if ws is not None:
        shot(ws, "c-work-station")


@step
def roi_tab():
    bn = state["bn"]
    tabs = bn.initiate_tabs.tab_widget
    tabs.setCurrentIndex(bn.initiate_tabs.roi_analysis_tab_index)
    settle(800)
    shot(bn, "05-roi-empty")
    _next_file["path"] = ATLAS
    bn.upload_files.upload_atlas_dialog()
    settle(2000)
    shot(bn, "06-roi-atlas-loaded")
    bn.tblROI._on_atlas_run_clicked()
    settle(2000)
    tw = bn.tblROI.table_widget
    tw.selectRow(0)
    bn.tblROI._on_row_selected()
    settle(2500)
    shot(bn, "07-roi-results")
    bn.tblROI.colour_mode_selector.setCurrentIndex(1)
    settle(2000)
    shot(bn, "08-roi-heatmap")


@step
def export_tab():
    bn = state["bn"]
    tabs = bn.initiate_tabs.tab_widget
    tabs.setCurrentIndex(tabs.count() - 1)
    settle(800)
    shot(bn, "09-save-export")
    shot(bn.initiate_tabs.tab_widget, "c-save-export")


@step
def whole_brain_close():
    bn = state["bn"]
    tabs = bn.initiate_tabs.tab_widget
    tabs.setCurrentIndex(0)
    settle(800)
    shot(bn.initiate_tabs.tab_widget, "c-whole-brain-tab")


def run_all():
    for fn in steps:
        try:
            print("step", fn.__name__, flush=True)
            fn()
        except Exception:
            import traceback
            traceback.print_exc()
    print("done", flush=True)
    app.quit()


QTimer.singleShot(300, run_all)
app.exec_()
