---
title: Templates and analysis masks
summary: Change the background template, and choose which voxels are included in the analysis.
---

Both are managed in the left sidebar. Click a section title to fold it away; click **+** in a section header to add an item.

![The left sidebar](../../../images/app/panel-sidebar.webp "The sidebar: statistical images, templates, atlases and the analysis mask. A filled dot marks the item in use.")

## Templates

The **Template** section lists the backgrounds you can show the results on: the built-in MNI templates, any template you uploaded, and your statistical map itself (marked *raw data*).

- **Switch template:** click it. The filled dot moves to the template in use.
- **Add a template:** click **+** in the section header and select a NIfTI file.

The template only changes what you see. TDPs are always computed on the statistical map's own voxel grid, so they do not change when you switch templates.

## Analysis mask

The analysis mask decides which voxels are analysed. Voxels outside it get no TDP; the voxel TDP panel shows *not analysed — outside the analysis mask* for them.

| Mask | Meaning |
|------|---------|
| **Non-zero voxels** *(auto)* | The default: every voxel that is neither NaN nor exactly zero |
| A mask you uploaded *(user)* | Only the voxels inside your mask |
| **All non-NaN voxels** *(legacy)* | Only shown for projects saved by older versions, which analysed the empty space around the brain too |

**Use your own mask:** click **+** in the **Analysis Mask** header and select a NIfTI brain mask. ARIbrain re-runs the analysis of the current statistical map with it. Uploaded masks stay in the list, so you can apply them to other maps with one click.

**Switch mask:** click another mask in the list. Because this re-runs the whole analysis for the current map, ARIbrain asks you to confirm first. The dot follows the map that is shown, so it moves when you switch to a map that uses a different mask.

> [!NOTE]
> A legacy mask cannot be chosen for new analyses. Click **Non-zero voxels** to re-analyse an old project with the current default.
