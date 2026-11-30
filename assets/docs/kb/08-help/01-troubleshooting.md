---
title: Troubleshooting
summary: Solutions to the problems users run into most often.
---

> [!TIP]
> For problems with downloading or opening the app itself, see the troubleshooting section of the [Installation page](index.php?page=install).

## The app does not open

- **macOS says the app "cannot be opened" or "is damaged":** this is the one-time security prompt for apps without a paid certificate. See [Install and launch](install-and-launch.md#the-first-time-you-open-the-app).
- **Windows shows "Windows protected your PC":** click **More info**, then **Run anyway**.
- **Linux: nothing happens:** run `./ARIbrain/ARIbrain` from a terminal to see the error. Missing OpenGL or xcb libraries are the usual cause.

## "No significant brain activations can be detected"

- Your data may not contain effects strong enough for a TDP above 0.
- Check that the map type is right (a p-map loaded as a z-map, or a wrong number of degrees of freedom for a t-map, gives wrong results).
- Check that the file is a statistical map and not, for example, a contrast (beta) image.

## Clusters disappear when I change the threshold

This is expected: a higher TDP threshold is stricter. Lower the threshold to see more clusters. See [Whole-brain thresholding](whole-brain-thresholding.md).

## The app is slow

- Pause the 3D viewer with **⏸** while you explore. See [The 3D viewer](3d-viewer.md).
- Close other programs to free memory.
- Very high resolution maps take longer; start exploring with a 2 mm map if you can.

## The crosshair coordinates are not what I expect

- Check that your NIfTI file has correct header information.
- Check that its sform/qform matrices are set properly.

## Atlas regions do not line up with the brain

- The atlas and the statistical map must be in the same standard space (for example both MNI). ARIbrain does not register images.
- Look in the message log for warnings about native or scanner space.
- Check the sform/qform of both files.

See [Prepare an atlas](preparing-an-atlas.md).

## ROI names show as "ROI 2001" and so on

No codebook was found. Click **Upload Codebook** on the ROI Analysis tab, or put the codebook next to the atlas file with a matching name. See [Prepare an atlas](preparing-an-atlas.md#the-codebook-optional).

## A region is missing from the ROI table

Regions with no voxels inside the analysis mask are skipped. The message log reports how many were skipped.

## Getting help

1. Look at the **message log** at the bottom right of the window. Warnings and errors are also saved in `~/.aribrain/aribrain.log`.
2. Start the app from a terminal to see the full error output (see [Install and launch](install-and-launch.md#launch)).
3. Ask on the [forum](index.php?page=forum), or report a bug on [GitHub](https://github.com/AriBrain/ari-core/issues). Please include your operating system, how you installed ARIbrain, and the relevant lines from the log.
