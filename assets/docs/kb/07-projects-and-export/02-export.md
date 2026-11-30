---
title: Export results
summary: The files ARIbrain writes for you, and how to use them in papers and other tools.
---

Open the **Save/Load and Export** tab and click **Export Results**. Choose a folder; ARIbrain writes all results for all loaded maps into it.

## Exported files

| File | Format | Contents |
|------|--------|----------|
| `cluster_table_N.csv` | CSV | The cluster table of each statistical map |
| `cluster_map_<filename>_N.nii.gz` | NIfTI | Cluster label map: each voxel holds its cluster number |
| `3d_cluster_view.png` | PNG | Screenshot of the current 3D view |
| `full_report.html` | HTML | Interactive report with settings, tables and images |
| `ARI_report_table.pdf` | PDF | Formatted cluster table for publication |
| `roi_table_<map>_N.csv` | CSV | The ROI table of each map with ROI results |
| `roi_atlas_map_<map>_N.nii.gz` | NIfTI | Atlas region labels (the **Label** column of the ROI table) |
| `roi_tdp_map_<map>_N.nii.gz` | NIfTI | Every region's voxels set to that region's TDP |

The three ROI files are only written for maps on which you ran the [ROI analysis](roi-analysis.md). `<map>` is the statistical map's file name without its extension.

## Using the cluster map

The cluster map opens in any NIfTI viewer, such as FSLeyes or MRIcron:

- value **0** is background;
- values **1 to N** are the cluster numbers, the same as the **Cluster** column in the CSV.

Overlay it on your data or use it to make figures. The ROI maps are on the statistical map's own voxel grid and only contain the analysed voxels, so they overlay directly on your data and on the cluster map.

## The HTML report

`full_report.html` opens in any web browser and contains:

- the analysis settings
- a tab for each statistical map
- the cluster tables with all statistics, and an explanation of the columns
- screenshots of the brain views
- an **ROI Analysis (User Atlas)** section when there are ROI results: the atlas name, the ROI table of each map and screenshots of the atlas overlay in the current colour mode (with the selected region outlined, if any)
