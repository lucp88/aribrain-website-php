---
title: The cluster table
summary: Every cluster with its size, TDP, peak and region, and how to select one.
---

After [thresholding](whole-brain-thresholding.md), open the **Cluster Analysis** tab. The **Cluster Statistics** table lists every cluster that meets the threshold, largest first.

![The cluster table](../../../images/app/panel-cluster-table.webp "The cluster table with cluster 19 selected (green).")

## Columns

| Column | Description |
|--------|-------------|
| **Cluster** | Cluster number. The same number is used in the exported cluster map (NIfTI). |
| **Unique ID** | Internal identifier that stays the same when you change thresholds |
| **Size** | Number of voxels |
| **TDP** | True Discovery Proportion lower bound (0–1) |
| **max(Z)** | The most extreme z-value in the cluster (negative for deactivations) |
| **MNI (x, y, z)** | MNI coordinates of the peak, in mm |
| **Region** | The AAL2 region at the peak |

The voxel coordinates of the peak are not in the table, but they are shown in the work station (**Vox**) and in the exported CSV.

## Select a cluster

Click a row. Then:

1. the row turns green;
2. the crosshair moves to the cluster's peak;
3. the selected cluster is shown at full strength in the brain views, the others are dimmed;
4. the 3D viewer shows only this cluster;
5. the [cluster work station](cluster-work-station.md) below the table loads the cluster.

![A selected cluster in the brain views](../../../images/app/main-cluster-analysis.webp "Cluster 19 (supplementary motor area) selected: highlighted in the slices and shown in 3D.")

You can also select a cluster from the brain views: put the crosshair on it, right-click and choose **Select Cluster (xyz)**. See [Brain views and navigation](brain-views-and-navigation.md#right-click-menu).

## Positive and negative clusters

With a two-sided test (the default), ARIbrain finds both activations and deactivations. Deactivation clusters have a negative **max(Z)**.
