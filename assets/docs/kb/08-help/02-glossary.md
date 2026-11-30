---
title: Glossary
summary: The terms used in ARIbrain and these docs.
---

| Term | Definition |
|------|------------|
| **ARI** | All-Resolutions Inference: a statistical framework that gives valid inference for all possible clusters at once |
| **Alpha (α)** | The significance level. TDP bounds hold with confidence 1 − α (default α = 0.05) |
| **Analysis mask** | The voxels that are analysed. Default: all voxels that are neither NaN nor zero |
| **Atlas** | An image that divides the brain into labelled regions; each integer value marks one region |
| **Centroid** | The centre of mass of a region |
| **Cluster** | A connected group of voxels that meet the threshold |
| **Codebook** | A text file that maps atlas labels to region names |
| **Connectivity** | Which voxels count as neighbours: 6 (sharing a face), 18 (face or edge) or 26 (face, edge or corner) |
| **Crosshair** | The red lines marking the current position in the brain views |
| **Degrees of freedom** | A parameter of the t-distribution, needed to convert t-values to p-values |
| **Gradient map** | For every voxel, the highest TDP of any cluster that contains it |
| **Hommel correction** | A multiple-testing method; ARI uses it to bound the number of truly inactive voxels |
| **Local minimum** | The voxel with the lowest p-value (most extreme statistic) in a cluster: its peak |
| **MNI coordinates** | Standard brain coordinates in millimetres (Montreal Neurological Institute space) |
| **NIfTI** | The standard file format for brain images (`.nii`, `.nii.gz`) |
| **Orthogonal views** | The three perpendicular slice views: sagittal, coronal and axial |
| **P-value** | The probability of data at least this extreme if there were no effect |
| **ROI** | Region of interest; in ARIbrain, one labelled region of an uploaded atlas |
| **Sform / qform** | Matrices in the NIfTI header that place the image in space |
| **Simes test** | The local test ARI uses by default; a robust variant is available for dependent data |
| **TDP** | True Discovery Proportion: the proportion of truly active voxels in a set. ARIbrain reports a lower bound |
| **Template** | An anatomical image shown as background |
| **Threshold** | The cut-off used to form clusters: a TDP or a z-value |
| **Voxel** | A 3D pixel, the smallest unit of a brain image |
| **Z-score** | A standardised statistic: how many standard deviations a value is from what is expected without an effect |
