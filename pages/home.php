<?php
// Screenshots in assets/images/app/ are captured from the real app with the
// scripts in docs/screenshots/ (see the README there).
$showcase = [
    [
        'id' => 'explore',
        'label' => 'Explore',
        'title' => 'Start from the gradient map',
        'text' => 'Right after loading, every voxel is coloured by the highest TDP of any cluster that contains it. Click anywhere to read the voxel TDP, MNI coordinates and atlas region.',
        'image' => 'main-gradient-map.webp',
        'alt' => 'ARIbrain showing the TDP gradient map on an MNI template in sagittal, coronal and axial views',
    ],
    [
        'id' => 'threshold',
        'label' => 'Threshold',
        'title' => 'Threshold by TDP, not by p-value',
        'text' => 'Pick a TDP, for example 0.75, and ARIbrain forms clusters that each contain at least 75% truly active voxels. A z-score threshold is available too.',
        'image' => 'main-whole-brain.webp',
        'alt' => 'ARIbrain after a whole-brain TDP threshold of 0.75, showing the resulting clusters',
    ],
    [
        'id' => 'refine',
        'label' => 'Refine',
        'title' => 'Grow or shrink a single cluster',
        'text' => 'Select a cluster in the table to jump to its peak and see it in 3D. In the work station, move its TDP up or down without touching the other clusters, and step back through the history.',
        'image' => 'main-cluster-analysis.webp',
        'alt' => 'ARIbrain cluster table with a selected cluster highlighted in the brain views and the 3D viewer',
    ],
    [
        'id' => 'roi',
        'label' => 'Atlas ROIs',
        'title' => 'Get a TDP for every region of your atlas',
        'text' => 'Upload your own labelled atlas, check that it lines up, and get a TDP lower bound for each region at once, with no extra multiple-comparison correction.',
        'image' => 'main-roi-heatmap.webp',
        'alt' => 'ARIbrain ROI analysis with atlas regions coloured by TDP and the ROI results table',
    ],
];
?>
<section class="hero hero-home">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 2a7 7 0 0 0-7 7c0 2.4 1.2 4.5 3 5.7V17a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-2.3c1.8-1.2 3-3.3 3-5.7a7 7 0 0 0-7-7z"/>
                    <path d="M9 21h6"/>
                </svg>
                Free desktop app &middot; Leiden University
            </div>
            <h1>Know how much of each cluster is <span>truly active</span></h1>
            <p class="hero-subtitle">
                ARIbrain brings All-Resolutions Inference to your fMRI results.
                Every cluster and every atlas region gets a guaranteed lower bound on its
                True Discovery Proportion, and you can explore and adjust them freely
                without losing statistical control.
            </p>
            <div class="hero-actions">
                <a href="index.php?page=install" class="btn btn-primary btn-lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Download ARIbrain
                </a>
                <a href="index.php?page=docs" class="btn btn-outline btn-lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/>
                        <path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/>
                    </svg>
                    Read the guide
                </a>
            </div>
            <p class="hero-platforms">macOS &middot; Windows &middot; Linux</p>
        </div>

        <figure class="app-window hero-window">
            <div class="app-window-bar" aria-hidden="true">
                <span></span><span></span><span></span>
                <strong>ARIbrain</strong>
            </div>
            <img src="assets/images/app/main-cluster-analysis.webp" width="2000" height="1118"
                 alt="The ARIbrain main window: brain slices with clusters, a 3D cluster view and the cluster statistics table">
        </figure>
    </div>
</section>

<section class="compat-strip" aria-label="Supported input">
    <div class="container">
        <span class="compat-label">Works with statistical maps from</span>
        <ul class="compat-list">
            <li>SPM</li>
            <li>FSL</li>
            <li>AFNI</li>
            <li>any NIfTI z-, t- or p-map</li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">See it in action</span>
            <h2>From statistical map to defensible conclusions</h2>
            <p>The same analysis, step by step. Every screenshot below is the real application.</p>
        </div>

        <div class="showcase" data-showcase>
            <div class="showcase-tabs" role="tablist" aria-label="ARIbrain features">
                <?php foreach ($showcase as $i => $item): ?>
                <button type="button" class="showcase-tab<?php echo $i === 0 ? ' active' : ''; ?>"
                        role="tab" id="showcase-tab-<?php echo $item['id']; ?>"
                        aria-controls="showcase-panel-<?php echo $item['id']; ?>"
                        aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                        tabindex="<?php echo $i === 0 ? '0' : '-1'; ?>">
                    <span class="showcase-step"><?php echo $i + 1; ?></span>
                    <span class="showcase-tab-text">
                        <span class="showcase-tab-label"><?php echo htmlspecialchars($item['label']); ?></span>
                        <span class="showcase-tab-title"><?php echo htmlspecialchars($item['title']); ?></span>
                    </span>
                </button>
                <?php endforeach; ?>
            </div>

            <div class="showcase-panels">
                <?php foreach ($showcase as $i => $item): ?>
                <div class="showcase-panel" role="tabpanel" id="showcase-panel-<?php echo $item['id']; ?>"
                     aria-labelledby="showcase-tab-<?php echo $item['id']; ?>"<?php echo $i === 0 ? '' : ' hidden'; ?>>
                    <p class="showcase-text"><?php echo htmlspecialchars($item['text']); ?></p>
                    <div class="app-window">
                        <div class="app-window-bar" aria-hidden="true"><span></span><span></span><span></span></div>
                        <img src="assets/images/app/<?php echo $item['image']; ?>" width="2000" height="1118"
                             alt="<?php echo htmlspecialchars($item['alt']); ?>" loading="lazy">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">Why ARIbrain?</span>
            <h2>Cluster inference that says what it means</h2>
            <p>Classic cluster-wise inference tells you a cluster contains <em>some</em> activation, which says little about a large cluster.
               ARIbrain tells you <em>how much</em>: the proportion of truly active voxels, valid for any cluster or region you look at.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/>
                    </svg>
                </div>
                <h3>True Discovery Proportion</h3>
                <p>A lower bound on the share of truly active voxels for every cluster, with confidence 1 &minus; &alpha;.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/><path d="M11 8v6M8 11h6"/>
                    </svg>
                </div>
                <h3>Explore without penalty</h3>
                <p>The guarantee holds at all thresholds at once, so trying different thresholds or zooming into a cluster needs no extra correction.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/>
                        <line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/>
                        <line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/>
                        <line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>
                    </svg>
                </div>
                <h3>Cluster work station</h3>
                <p>Grow or shrink one cluster by changing its TDP, with undo and redo, while the rest of the map stays as it is.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                </div>
                <h3>ROI analysis</h3>
                <p>Bring your own labelled atlas and get a TDP for every region in one run, shown as a table and as a heatmap.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 2a10 10 0 1 0 10 10"/><path d="M12 6v6l4 2"/><path d="M22 2l-5 5"/><path d="M17 2h5v5"/>
                    </svg>
                </div>
                <h3>2D and 3D views</h3>
                <p>Linked sagittal, coronal and axial slices on an MNI template or your own, plus a rotatable 3D view of the selected cluster.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                        <path d="M12 18v-6"/><path d="M9 15l3 3 3-3"/>
                    </svg>
                </div>
                <h3>Ready-to-share results</h3>
                <p>Export cluster and ROI tables (CSV), label maps (NIfTI), a PDF table and an HTML report, and save the whole session as a project.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="workflow-section">
            <div class="workflow-content">
                <span class="section-eyebrow">How it works</span>
                <h2>Four steps, no scripting</h2>
                <p>ARIbrain wraps the ARI method in a point-and-click interface, so you can use it on the maps your existing pipeline already produces.</p>
                <ul class="workflow-steps">
                    <li>
                        <span class="step-number">1</span>
                        <div class="step-content">
                            <h4>Load your map</h4>
                            <p>Open a z-, t- or p-map (NIfTI) and pick a background template.</p>
                        </div>
                    </li>
                    <li>
                        <span class="step-number">2</span>
                        <div class="step-content">
                            <h4>ARI runs automatically</h4>
                            <p>The whole-brain analysis takes seconds and shows the gradient map.</p>
                        </div>
                    </li>
                    <li>
                        <span class="step-number">3</span>
                        <div class="step-content">
                            <h4>Threshold and explore</h4>
                            <p>Set a TDP threshold, inspect clusters, refine them or run an ROI analysis.</p>
                        </div>
                    </li>
                    <li>
                        <span class="step-number">4</span>
                        <div class="step-content">
                            <h4>Export and save</h4>
                            <p>Write tables, maps and a report, and keep the session as an <code>.ari</code> project.</p>
                        </div>
                    </li>
                </ul>
                <a href="index.php?page=docs&amp;article=first-analysis" class="text-link">
                    Follow the step-by-step tutorial
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="workflow-visual">
                <figure class="app-window">
                    <div class="app-window-bar" aria-hidden="true"><span></span><span></span><span></span></div>
                    <img src="assets/images/app/start-new-project.webp" width="1480" height="760" loading="lazy"
                         alt="The New Project screen: choose a statistical map, its type and a background template">
                </figure>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Ready to try it on your own data?</h2>
        <p>ARIbrain is free. Download the app for macOS, Windows or Linux, or install it from source.</p>
        <div class="hero-actions">
            <a href="index.php?page=install" class="btn btn-primary btn-lg">Download ARIbrain</a>
            <a href="<?php echo GITHUB_URL; ?>" class="btn btn-outline btn-lg btn-outline-inverse" target="_blank" rel="noopener">
                View on GitHub
            </a>
        </div>
    </div>
</section>
