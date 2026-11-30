---
title: Prepare an atlas
summary: Which atlas files work for ROI analysis, and how to give regions names with a codebook.
---

ROI analysis takes the regions of an atlas you provide and computes a TDP for each of them. This page describes what the atlas file must look like. To run the analysis, see [ROI analysis](roi-analysis.md).

## The atlas file

The atlas must be:

- a **3D NIfTI** file (`.nii` or `.nii.gz`);
- **integer-labelled:** all voxels with the same value belong to the same region, and `0` is background. Non-integer labels are rounded to the nearest integer;
- in the **same standard space as your statistical map**, for example both in MNI space.

> [!WARNING]
> ARIbrain aligns the atlas to your data using the NIfTI headers only. It does **not** register images. If your statistical map is in native (scanner) space, the regions land in the wrong place and the TDPs are meaningless. ARIbrain writes a warning to the message log when the atlas, or a raw-data background, does not report a standard space in its header.

## The codebook (optional)

A codebook is a text file that gives each region a name. It uses the same format as the AAL2 codebook that comes with ARIbrain: one region per line, with at least three columns separated by spaces or tabs.

- The **first** column is ignored.
- The **last** column is the integer label.
- Everything **in between** is the name. Underscores are shown as spaces.

```
1  Precentral_L     2001
2  Precentral_R     2002
3  Frontal_Sup_2_L  2101
```

Regions without a name in the codebook are called `ROI <label>`. Codebook lines for labels that are not in the atlas are ignored.

### Automatic pick-up

ARIbrain finds the codebook by itself when it sits next to the atlas with one of these names. For an atlas called `myatlas.nii.gz`:

- `myatlas.txt`
- `myatlas_CodeBook.txt`
- `myatlas_codebook.txt`
- `myatlas_labels.txt`

You can also attach a codebook later with **Upload Codebook** on the ROI Analysis tab.

## Example

The screenshots in these docs use the AAL2 atlas (MNI space, 120 regions) with its codebook, on a z-map in MNI space.
