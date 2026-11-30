---
title: Brain views and navigation
summary: Move through the brain with the crosshair, coordinates and the right-click menu.
---

![The brain views](../../../images/app/panel-views.webp "Sagittal, coronal and axial slices, the 3D viewer, and the controls below them.")

## The three slice views

| View | Shows | Orientation labels |
|------|-------|--------------------|
| **Sagittal** | A slice from left to right through the brain | A/P and S/I |
| **Coronal** | A slice from front to back | L/R and S/I |
| **Axial** | A slice from top to bottom | L/R and A/P |

Each view shows the background template in grey, the results on top in colour, and red crosshair lines at the current position. The letters at the edges (**L**eft, **R**ight, **A**nterior, **P**osterior, **S**uperior, **I**nferior) come from the NIfTI header, so they reflect the real orientation of your data.

## Move the crosshair

- **Click** anywhere in a slice: the crosshair moves there and the other views update.
- **Click and drag** to move continuously, for example to follow a structure.
- **Type coordinates** in the **X**, **Y** and **Z** boxes under the views, or use their arrows, and press Enter.

The panel on the right (Whole Brain TDP tab) shows the voxel and MNI coordinates of the crosshair, its AAL2 region and its TDP.

## Right-click menu

Right-click in a slice view to select what is under the crosshair:

| Menu item | What it does |
|-----------|--------------|
| **Select Cluster (xyz)** | Selects the cluster under the crosshair |
| **Select Cluster (Local Minimum)** | Selects the cluster under the crosshair and moves the crosshair to its peak: the voxel with the lowest p-value (most extreme statistic) |
| **Select ROI (xyz)** | On the ROI Analysis tab: selects the atlas region at the crosshair |

On the ROI Analysis tab the cluster items are replaced or greyed out, because they only apply to clusters.

## View controls

![The view controls](../../../images/app/panel-view-controls.webp "Orthogonal Controls (left) and 3D Controls (right).")

**Orthogonal Controls**

- **Slider:** the opacity of the coloured overlay. Slide left to see more of the anatomy.
- **Reset View:** redraws the slice views with the default zoom and position.
- **X / Y / Z:** the crosshair position.

**3D Controls:** turn the 3D view to a standard direction: **Left** or **Right** (sagittal), **Ant.** or **Post.** (coronal), **Supp.** or **Inf.** (axial).
