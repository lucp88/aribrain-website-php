# App screenshots for the website

The home page and the Docs (`assets/docs/kb/`) use real screenshots of ARIbrain, stored as WebP in `assets/images/app/`. These two scripts regenerate them after the app's interface changes. This folder is not deployed.

## Regenerate

You need a checkout of [ari-core](https://github.com/AriBrain/ari-core) with its dev environment (`python3.10 -m venv .venv && .venv/bin/pip install -e .`), on macOS with a display.

```bash
ARI=~/path/to/ari-core
cd docs/screenshots
"$ARI/.venv/bin/python" capture.py /tmp/aribrain-shots          # ~1 minute, windows appear on screen
"$ARI/.venv/bin/python" process.py /tmp/aribrain-shots ../../assets/images/app
```

Then look at the images, commit them, and deploy.

## What the scripts do

- `capture.py` opens the start screen and the New Project form, loads the demo z-map that ships with ari-core (`public/demo_data/z.nii`) on the MNI T1 template, runs ARI, thresholds at TDP 0.75, selects a cluster, uploads the bundled AAL2 atlas and runs the ROI analysis, and saves a PNG of each state. The 3D viewer (OpenGL) is rendered separately and pasted in, because a normal window grab leaves it black. Home-directory paths in the message log are shortened to `~`.
- `process.py` scales the full windows to 2000 px and crops panels (sidebar, cluster table, work station, …) using the widget positions that `capture.py` saved as JSON. File names stay the same, so the Markdown and `pages/home.php` keep working.

If a new image is needed, add a step in `capture.py` (a state + `shot(...)`) and a line in `process.py`.
