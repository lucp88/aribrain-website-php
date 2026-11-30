---
title: How ARI works
summary: What ARIbrain computes when you load a map, and how to read a TDP.
---

## True Discovery Proportion

For any set of voxels, such as a cluster or an atlas region, the **True Discovery Proportion (TDP)** is the fraction of those voxels that is truly active. It cannot be known exactly, but ARI gives a **lower bound** that holds with confidence 1 − α (95% with the default α = 0.05).

| TDP | Meaning |
|-----|---------|
| **1.00** | All voxels in the set are truly active |
| **0.75** | At least 75% are truly active |
| **0.50** | At least half are truly active |
| **0.00** | No evidence that any voxel in the set is active |

The bounds hold for **all possible sets at once**. That is why you can explore freely: try thresholds, refine clusters or test atlas regions, without correcting for the number of looks.

## What happens when you load a map

ARIbrain runs the analysis automatically, in these steps:

1. **Hommel correction** bounds the number of truly inactive voxels, which gives the whole-brain TDP (shown in the message log).
2. **Adjacency:** for every voxel, its neighbours are found (18-connectivity by default).
3. **Cluster tree:** a hierarchy of all clusters that can occur at any threshold is built.
4. **TDP computation:** the TDP bound is computed for the clusters in the tree.
5. **Gradient map:** for every voxel, the highest TDP of any cluster containing it.

The heavy steps run in compiled C++ code; for a typical whole-brain map at 2 mm the analysis takes seconds. A progress window shows each step.

## The gradient map

![The gradient map](../../../images/app/main-gradient-map.webp "The gradient map right after loading a map. Red: voxels that can belong to a high-TDP cluster.")

Right after the analysis the views show the gradient map. A voxel's value is the highest TDP you could reach with a cluster that includes it. It is a quick way to see where strong, specific activation is.

![The voxel TDP panel](../../../images/app/panel-whole-brain-tab.webp "The Whole Brain TDP tab. The panel shows the TDP at the crosshair, here 1.00 in the supplementary motor area.")

The panel on the **Whole Brain TDP** tab shows, for the voxel under the crosshair:

- **Voxel TDP** (before thresholding): its gradient-map value, the highest TDP of any cluster that contains it
- **Cluster TDP** (after thresholding): the TDP of the cluster it belongs to
- its voxel and MNI coordinates, its AAL2 region, and a summary of the map (type, size, voxel size and number of analysed voxels)

If a voxel lies outside the [analysis mask](templates-and-masks.md#analysis-mask), the panel says *not analysed — outside the analysis mask*.

## Analysis settings

The analysis uses the settings in **File → Analysis Settings**:

| Setting | Default | Options |
|---------|---------|---------|
| Significance level (alpha) | 0.05 | Any value between 0 and 1 |
| Connectivity criterion | 18 | 6 (faces), 18 (faces and edges), 26 (faces, edges and corners) |
| Local test | Simes | Simes, or the robust variant of Simes |
| Statistical test | Two-sided | Two-sided or one-sided |

The settings in use are listed in the message log and in the exported HTML report.

## Read more

- Rosenblatt, Finos, Weeda, Solari & Goeman (2018). *All-Resolutions Inference for brain imaging.* NeuroImage, 181, 786–796.
- Goeman & Solari (2011). *Multiple testing for exploratory research.* Statistical Science, 26(4), 584–597.
- More papers and talks on the [Publications page](index.php?page=publications).
