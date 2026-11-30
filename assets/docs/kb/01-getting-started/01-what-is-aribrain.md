---
title: What is ARIbrain?
summary: A desktop app that tells you how much of a cluster or brain region is truly active, using All-Resolutions Inference.
---

ARIbrain is a desktop application for cluster-based inference on fMRI statistical maps with the **All-Resolutions Inference (ARI)** framework, developed at Leiden University.

![The ARIbrain main window with a selected cluster](../../../images/app/main-cluster-analysis.webp "The main window: brain slices with clusters on the left, the cluster table and work station on the right.")

## The problem it solves

Classic cluster-wise inference only tells you that a significant cluster contains *at least one* active voxel. The larger the cluster, the less that says about where the activation actually is. This is known as the *spatial specificity paradox*.

ARI answers a more useful question: **what proportion of the voxels in this cluster is truly active?** That proportion is the **True Discovery Proportion (TDP)**. ARIbrain gives every cluster a lower bound for it. A TDP of 0.75 means that, with confidence 1 − α, at least 75% of the cluster's voxels are truly active.

## What you can do with it

- Show statistical maps on a template in linked sagittal, coronal and axial views and in 3D
- Form clusters with a guaranteed TDP by thresholding on TDP instead of on a p-value
- Grow or shrink any single cluster interactively and see its TDP update
- Compute a TDP for every region of your own anatomical atlas ([ROI analysis](roi-analysis.md))
- Export tables, label maps and a report, and save the session as a project

## Why exploring is allowed

ARI gives simultaneous guarantees: the TDP bounds hold for all possible clusters at once. You can therefore try different thresholds, zoom into a sub-cluster or test atlas regions after looking at the data, without inflating the false positive rate and without extra multiple-comparison corrections.

> [!TIP]
> New here? Continue with [Install and launch](install-and-launch.md), then follow [Your first analysis](first-analysis.md).
