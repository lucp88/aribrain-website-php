---
title: Your first analysis
summary: A guided tour from a statistical map to clusters with a guaranteed TDP and an exported report.
---

This tutorial walks through a complete analysis. You need a statistical map in NIfTI format (`.nii` or `.nii.gz`), for example a z-map from SPM, FSL or AFNI, in MNI space.

## Step 1: Load your map

1. Open ARIbrain and click **New Project**.
2. Click **Browse** and select your statistical map. A preview appears on the right.
3. Check the **file type**. ARIbrain reads it from the file header when it can. For a t-map you are asked for the degrees of freedom.
4. Choose a **background**, for example **MNI Template T1**.
5. Click **Next**.

![The New Project screen](../../../images/app/start-new-project.webp "Choose the statistical map, its type and the background template, then click Next.")

ARIbrain now runs the ARI analysis. This takes a few seconds to a minute, depending on the size of your data.

## Step 2: Read the gradient map

When the analysis is done the main window opens on the **Whole Brain TDP** tab. The brain views show the **gradient map**: for every voxel, the highest TDP of any cluster that contains it. Red areas can be part of clusters with a high TDP.

![The gradient map after loading](../../../images/app/main-gradient-map.webp "The gradient map. The panel on the right shows the voxel TDP at the crosshair.")

Click anywhere in a brain view to move the crosshair. The panel on the right shows the TDP of the voxel under the crosshair, its MNI coordinates and its AAL2 region.

## Step 3: Threshold on TDP

On the **Whole Brain TDP** tab, the threshold is set to **0.75** by default. Click **Run**.

ARIbrain now forms clusters in which, with 95% confidence, at least 75% of the voxels are truly active. Use the slider, the **−** and **+** buttons or the text box to try another value. See [Whole-brain thresholding](whole-brain-thresholding.md).

![Clusters after a TDP threshold of 0.75](../../../images/app/main-whole-brain.webp "Clusters after thresholding at TDP 0.75. The Cluster Analysis tab title lights up when new clusters are ready.")

## Step 4: Inspect the clusters

Open the **Cluster Analysis** tab. The table lists every cluster with its size, TDP, peak z-value, peak location and AAL2 region.

1. Click a row. The crosshair jumps to the cluster's peak, the cluster is highlighted in the brain views and shown in the 3D viewer.
2. In the **Selected Cluster Work Station** below the table, move the slider to raise or lower the TDP of this cluster only. A higher TDP makes it smaller, a lower TDP makes it larger.

![A selected cluster in the cluster table](../../../images/app/panel-cluster-table.webp "The cluster table with one cluster selected.")

More in [The cluster table](cluster-table.md) and [The cluster work station](cluster-work-station.md).

## Step 5: Export and save

Open the **Save/Load and Export** tab:

- **Export Results** writes the cluster tables (CSV), the cluster label maps (NIfTI), a PDF table and an HTML report to a folder you choose.
- **Save Project** stores the whole session as an `.ari` file, so you can continue later.

See [Export results](export.md) and [Save and load projects](save-and-load.md).

## Next steps

- Compute a TDP for every region of an atlas: [ROI analysis](roi-analysis.md)
- Learn the rest of the window: [Interface overview](interface-overview.md)
- Understand what the numbers mean: [How ARI works](how-ari-works.md)
