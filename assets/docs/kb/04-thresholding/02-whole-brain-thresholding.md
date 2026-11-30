---
title: Whole-brain thresholding
summary: Turn the map into clusters, either by a TDP threshold or by a z-score threshold.
---

Thresholding happens on the **Whole Brain TDP** tab. Choose the method in the **Thresholding Method** dropdown.

![The Whole Brain TDP tab](../../../images/app/panel-whole-brain-tab.webp "The Whole Brain TDP tab with the default TDP threshold of 0.75.")

## Controls

| Control | Function |
|---------|----------|
| **Thresholding Method** | TDP-based or z-score based |
| **Slider** | Set the threshold |
| **− / +** | Change the threshold in steps of 0.01 |
| **Text box** | Type an exact value; press Enter to apply |
| **Run** | Apply the value in the text box |

When the clusters are ready, the **Cluster Analysis** tab title lights up. Open it to see the [cluster table](cluster-table.md).

## TDP-based thresholding

**What it does:** forms clusters in which at least the chosen proportion of voxels is truly active.

1. Select **TDP-based** (the default).
2. Set the TDP, for example **0.75** for 75%. The default is 0.75.
3. Click **Run**.

Higher values are stricter and give fewer and smaller clusters. The slider runs from the lowest TDP that is possible for this map up to 1.0; if you type a value below that, ARIbrain uses the lowest possible value and says so in the message log.

![Clusters after a TDP threshold of 0.75](../../../images/app/main-whole-brain.webp "After thresholding at 0.75 every cluster has a TDP of at least 0.75.")

**Interpretation:** with a threshold of 0.75, every cluster has a TDP of at least 0.75: with 95% confidence (α = 0.05), at least 75% of its voxels are truly active.

## Z-score based thresholding

**What it does:** the classic approach. Voxels above a z-value form clusters, and ARIbrain then computes the TDP of each cluster.

1. Select **Z-score based**.
2. Set the z threshold, for example **3.0**.
3. Click **Run**.

Clusters are the connected groups of voxels above the threshold. Their TDPs differ: a large cluster formed at a low threshold can have a low TDP, which tells you that only a small part of it is clearly active.

**Interpretation:** each cluster's TDP tells you the proportion of truly active voxels in that cluster.

## Which one should I use?

| Use | When |
|-----|------|
| **TDP-based** | You want clusters that are guaranteed to be mostly active. This is the natural choice with ARI. |
| **Z-score based** | You want to compare with a conventional cluster analysis, or report TDPs for clusters defined in the usual way. |

You can switch and re-run as often as you like. Because ARI's bounds hold for all clusters at once, this does not invalidate the results.
