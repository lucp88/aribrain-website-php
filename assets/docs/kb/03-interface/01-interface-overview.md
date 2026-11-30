---
title: Interface overview
summary: What each part of the main window is for.
---

![The ARIbrain main window](../../../images/app/main-cluster-analysis.webp "The main window during a cluster analysis.")

The main window has three columns.

| Area | Where | What it does |
|------|-------|--------------|
| **Sidebar** | Left | Statistical maps, templates, atlases and the analysis mask |
| **Brain views** | Middle | Sagittal, coronal and axial slices, the 3D cluster viewer, and the view controls below them |
| **Analysis panel** | Right | Four tabs, the cluster work station and the message log |

## Sidebar

Lists everything loaded in the project, in four foldable sections. Click an item to use it; click **+** in a section header to add one.

- **Statistical Images:** your maps. The green **ARI ✓** badge means the analysis has run. See [Work with several statistical maps](multiple-maps.md).
- **Template:** the background images. See [Templates and analysis masks](templates-and-masks.md).
- **Atlas:** the built-in AAL2 atlas (used to name the region under the crosshair) and your own atlas for [ROI analysis](roi-analysis.md).
- **Analysis Mask:** which voxels are analysed. See [Templates and analysis masks](templates-and-masks.md#analysis-mask).

## Brain views

Three linked slice views and a 3D view. Click in any slice to move the crosshair; all views follow. See [Brain views and navigation](brain-views-and-navigation.md) and [The 3D viewer](3d-viewer.md).

## Analysis tabs

| Tab | Use it to |
|-----|-----------|
| **Whole Brain TDP** | Read the voxel TDP at the crosshair and threshold the whole map. See [Whole-brain thresholding](whole-brain-thresholding.md). |
| **Cluster Analysis** | See all clusters in a table and select one. See [The cluster table](cluster-table.md). |
| **ROI Analysis** | Upload an atlas and compute a TDP per region. See [ROI analysis](roi-analysis.md). |
| **Save/Load and Export** | Save or load a project and export results. See [Save and load projects](save-and-load.md). |

Below the tabs is the **Selected Cluster Work Station**, for changing the TDP of one cluster. It is hidden on the ROI Analysis tab. See [The cluster work station](cluster-work-station.md).

## Message log

![The message log](../../../images/app/panel-message-log.webp "The message log at the bottom right.")

The log at the bottom right shows what ARIbrain is doing: the loaded files, the analysis settings, results such as the whole-brain TDP, and any warnings. Messages tagged **[WARN]** or **[ERROR]** are also written to `~/.aribrain/aribrain.log`, which is useful when you [report a problem](troubleshooting.md#getting-help). Click the ⧉ button to open the log in its own window.

## Menu bar

- **File → Analysis Settings:** the significance level (alpha, default 0.05), the connectivity criterion (6, 18 or 26 neighbours, default 18), the local test (Simes or its robust variant) and a two- or one-sided test. See [How ARI works](how-ari-works.md#analysis-settings).
