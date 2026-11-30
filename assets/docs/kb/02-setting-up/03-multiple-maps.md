---
title: Work with several statistical maps
summary: Load more maps into the same project and switch between them.
---

A project can hold several statistical maps, for example different contrasts of the same study. They are listed under **Statistical Images** in the left sidebar.

## Add a map

1. Click **+** in the **Statistical Images** header.
2. Select the NIfTI file and set its map type if asked (and the degrees of freedom for a t-map).
3. The map is added to the list.

## Switch between maps

Click a map in the list. The views, tables and panels switch to that map. If ARI has not run for it yet, ARIbrain prompts you to run it.

The badge next to each map tells you its state:

| Badge | Meaning |
|-------|---------|
| Grey **ARI** | The analysis has not run yet |
| Green **ARI ✓** | The analysis is done |

## What is shared and what is not

- **Templates** and the **atlas** for [ROI analysis](roi-analysis.md) are shared by all maps.
- **Thresholds, clusters and ROI results** belong to one map. After switching, run the threshold or the ROI analysis again for that map.
- Each map keeps its own **analysis mask**, see [Templates and analysis masks](templates-and-masks.md#analysis-mask).
- An export contains the results of every map, see [Export results](export.md).
