---
title: Quick reference
summary: Mouse actions, key thresholds and file types on one page.
---

## Mouse and keyboard

| Action | How |
|--------|-----|
| Move the crosshair | Click in any slice view |
| Move continuously | Click and drag in a slice view |
| Go to exact coordinates | Type in the X, Y, Z boxes and press Enter |
| Select the cluster at the crosshair | Right-click → **Select Cluster (xyz)** |
| Select the ROI at the crosshair | Right-click → **Select ROI (xyz)** (ROI Analysis tab) |
| Select a cluster or ROI | Click its row in the table |
| Apply a threshold | Type it in the threshold box and press Enter, or click **Run** |
| Rotate the 3D view | Click and drag in the 3D viewer |
| Zoom the 3D view | Scroll wheel |
| Pause the 3D view | **⏸** in the 3D viewer |
| Undo / redo a cluster change | **↺** / **↻** in the work station |

## Key TDP values

| TDP | Meaning |
|-----|---------|
| 1.00 | All voxels in the cluster are truly active |
| 0.75 | At least 75% are truly active (the default threshold) |
| 0.50 | At least 50% are truly active |
| 0.00 | No evidence of any truly active voxel |

## File types

| Extension | What it is |
|-----------|------------|
| `.nii` | Uncompressed NIfTI image |
| `.nii.gz` | Compressed NIfTI image |
| `.ari` | ARIbrain project |
| `.txt` | Atlas codebook (region names) |
| `.csv` | Exported cluster or ROI table |
| `.html` | Exported report |
