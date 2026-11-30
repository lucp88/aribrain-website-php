---
title: Start a new project
summary: Load a statistical map, set its type and choose the background template.
---

Click **New Project** on the start screen. The setup screen has three settings and a preview.

![The New Project screen](../../../images/app/start-new-project.webp "The setup screen with a z-map loaded and the MNI T1 template selected.")

## Load a statistical map

1. Click **Browse** next to the file field.
2. Select your statistical map: an uncompressed (`.nii`) or compressed (`.nii.gz`) NIfTI file.
3. A preview of the sagittal, coronal and axial middle slices appears on the right, with the image dimensions and voxel size.

## Select the map type

ARIbrain tries to read the map type from the NIfTI header (the intent code, or the SPM description for SPM t-maps). If it cannot tell, a red message asks you to choose. You can always override the detected type.

| Map type | Description | Extra input |
|----------|-------------|-------------|
| **z-map** | Z-scores | None |
| **t-map** | T-statistics | Degrees of freedom |
| **p-map** | P-values | None |

> [!IMPORTANT]
> For a t-map, enter the correct **degrees of freedom** when ARIbrain asks for them. They are needed to convert t-values to p-values, and a wrong value changes every TDP.

## Choose a background

The background is the anatomical image shown under the results. It does not change the statistics.

| Option | Description |
|--------|-------------|
| **Raw Data** | Your statistical map itself, without a template |
| **MNI Template T1** | The MNI152 T1-weighted template |
| **MNI Template GM** | The MNI152 grey matter probability template |
| **Upload Template** | Your own anatomical image |

You can switch templates or add more later from the sidebar, see [Templates and analysis masks](templates-and-masks.md).

## Run

Click **Next**. The main window opens and ARIbrain runs the ARI analysis straight away; a progress window shows the steps. Continue with [Your first analysis](first-analysis.md#step-2-read-the-gradient-map) or the [Interface overview](interface-overview.md).
