---
title: ROI analysis
summary: Upload an atlas, check that it lines up, and get a TDP for every region at once.
---

ROI analysis is an alternative to cluster-based inference. Instead of forming clusters from your data, ARIbrain uses the regions of an atlas you provide and computes a TDP for each region.

**What a region's TDP means:** a TDP of 0.40 means that, with confidence 1 − α, at least 40% of the voxels in that region are truly active. It uses the same ARI method and the same α as the cluster analysis. The guarantee holds for all regions at once, so no multiple-comparison correction is needed, however many regions your atlas has.

All ROI work happens on the **ROI Analysis** tab.

![The ROI Analysis tab before an atlas is loaded](../../../images/app/panel-roi-empty.webp "The ROI Analysis tab with its explanation open.")

## 1. Upload an atlas

1. Make sure your atlas meets the requirements in [Prepare an atlas](preparing-an-atlas.md).
2. Open the **ROI Analysis** tab and click **Upload Atlas**, or click **+** in the **Atlas** section of the sidebar.
3. Select the atlas NIfTI file.

After the upload:

- the brain views show the atlas on the template, one colour per region;
- **ROIs loaded** shows the number of regions;
- the table lists every region by name and label; the other columns stay empty until you run the analysis;
- the message log reports the number of regions and whether a codebook was found;
- the atlas appears in the sidebar with a *user* badge. Clicking it there opens the ROI Analysis tab.

Only one user atlas can be loaded at a time. Uploading another one replaces it and clears its ROI results for all maps. The built-in AAL2 atlas stays available for naming the region under the crosshair.

## 2. Check the alignment

![An atlas shown on the template](../../../images/app/views-roi-atlas.webp "The AAL2 atlas on the MNI template, one colour per region.")

Before you click **Run**, move through the brain views and check that the regions match the anatomy of the template. The strip above the table names the region under the crosshair:

```
Crosshair → Supp Motor Area L (label 2401)  TDP —  MNI (0, 12, 53)
```

If the regions are clearly shifted, flipped or scaled, the atlas and the statistical map are probably in different spaces. Fix that before running the analysis.

## 3. Run

1. Make sure ARI has run for the current statistical map (green **ARI ✓** badge in the sidebar).
2. Click **Run** on the ROI Analysis tab.
3. A progress window shows each region as it is computed. Click **Cancel** to stop.

The first run on a map takes a little longer while ARIbrain prepares the calculation. Regions with no voxels inside the analysis mask are skipped and left out of the table; the message log says how many.

TDPs are computed on the statistical map's own voxel grid, so they do not change when you switch the background template.

## 4. Read the results

![The ROI results table](../../../images/app/panel-roi-table.webp "ROI results, sorted by TDP. Parietal Inf R has the highest TDP in this example: 0.711.")

Rows are sorted by TDP, highest first.

| Column | Description |
|--------|-------------|
| **ROI** | Region name from the codebook, or `ROI <label>` |
| **Label** | The region's integer label in the atlas |
| **Size (vox)** | Number of the region's voxels that were analysed (inside the analysis mask, on the statistical map's grid) |
| **TDP** | TDP lower bound for the region (0–1) |
| **Centroid (vox)** | Centre of the region, in voxel coordinates of the displayed template |
| **Centroid (MNI)** | Centre of the region in MNI coordinates (mm) |

> [!NOTE]
> The centroid is the region's centre of mass. For curved or split regions it can lie just outside the region itself.

## 5. Select regions

**From the table:** click a row. The crosshair moves to the region's centroid, the region is outlined in cyan in the brain views and shown in the 3D viewer.

**From the brain views:** move the crosshair onto a region, right-click and choose **Select ROI (xyz)**. The region is selected and highlighted in the table; the crosshair stays where you put it.

On this tab the cluster work station is hidden to give the table more room, and **Select Cluster (Local Minimum)** is greyed out in the right-click menu.

## Colour modes

![Regions coloured by TDP](../../../images/app/views-roi-heatmap.webp "TDP heatmap: regions with a higher TDP are yellower.")

The dropdown next to **ROIs loaded** sets how regions are coloured:

| Mode | Description |
|------|-------------|
| **Categorical** | Every region has its own fixed colour (default) |
| **TDP heatmap** | Regions are coloured by TDP on a viridis scale, from dark purple (lowest) to yellow (highest) |

The heatmap becomes available after **Run**. Its scale runs from the lowest to the highest TDP of the current analysis, so colours cannot be compared between maps. The app shows no colour legend; the HTML report states the range at the time of export.

## Several maps and tabs

- **Several statistical maps:** the atlas is shared by all loaded maps, but ROI results belong to one map. After switching maps, click **Run** again. The atlas is aligned automatically to maps you add later.
- **Switching tabs:** the Whole Brain TDP and Cluster Analysis tabs show the cluster overlay; the ROI Analysis tab shows the atlas. ARIbrain remembers the selection and view of each, so you can switch back and forth without losing your place.
- **Export and save:** ROI tables and maps are included in the [export](export.md), and the ROI results are saved in the [project](save-and-load.md).
