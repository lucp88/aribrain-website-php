---
title: Save and load projects
summary: Store the whole session in an .ari file and continue later.
---

![The Save/Load and Export tab](../../../images/app/panel-save-export.webp "The Save/Load and Export tab.")

## Save a project

1. Open the **Save/Load and Export** tab.
2. Click **Save Project**.
3. Choose a location and file name. The project is saved as an `.ari` file.

**What is saved:**

- all loaded statistical maps and their ARI results
- thresholds and settings
- your cluster changes from the work station
- the templates
- the state of the window: selected clusters and crosshair position
- ROI analysis: where the atlas file is, its codebook and the ROI results

> [!IMPORTANT]
> The atlas image itself is **not** stored in the `.ari` file. When you load the project, ARIbrain reads the atlas again from its original location. If the file was moved or deleted, the ROI results are still shown but the atlas overlay is not. Upload the atlas again and click **Run** to restore it (uploading an atlas clears the previous ROI results).

## Load a project

**From the start screen:** click **Load Project** and select your `.ari` file. The whole session is restored.

**From the main window:** open the **Save/Load and Export** tab, click **Load Project** and select the file.

Projects saved by an older version of ARIbrain can still be loaded. If the file format differs, the message log warns that some fields may load with their default values.
