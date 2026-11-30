---
title: The cluster work station
summary: Grow or shrink one cluster by changing its TDP, with undo and redo.
---

The **Selected Cluster Work Station** sits below the analysis tabs. It shows the selected cluster and lets you change its TDP without affecting the other clusters.

![The cluster work station](../../../images/app/panel-work-station.webp "The work station with cluster 19 selected at TDP 0.75.")

## Change the TDP of one cluster

Select a cluster in the [cluster table](cluster-table.md) first. Then:

| Control | Function |
|---------|----------|
| **Slider** | Set the TDP for this cluster |
| **− / +** | Change it in steps of 0.01 |
| **Text box** | Shows the current value |
| **↺ / ↻** | Go back or forward through your changes |

**What happens:**

- **Lower the TDP:** the cluster grows and takes in more voxels, but the guaranteed proportion of active voxels drops.
- **Raise the TDP:** the cluster shrinks to the voxels where the evidence is strongest.

The boundaries in the brain views, the 3D view and the values in the table update as you go. The other clusters stay as they are.

> [!TIP]
> Raising the TDP of a large cluster is a way to find out *where* in it the activation is concentrated.

## History

Every change is stored. Use **↺** to go back to the previous state and **↻** to go forward again.

> [!NOTE]
> A cluster with TDP 0 cannot be adjusted: there is no evidence of any active voxel in it.

The work station is hidden on the **ROI Analysis** tab, because it only applies to clusters.
