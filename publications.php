<?php
$pageTitle = 'Publications';
$currentPage = 'publications.php';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Research Output</span><h1>Publications</h1><p>Selected demonstration publications across journals and conferences.</p></div></section>
<section class="section">
    <div class="container">
        <div class="filter-bar">
            <label for="publication-search">Search publications</label>
            <input id="publication-search" type="search" placeholder="Search title, journal, or keyword">
            <label for="publication-filter">Filter by category</label>
            <select id="publication-filter"><option value="all">All categories</option><option value="international">International Journal</option><option value="national">National Journal</option><option value="conference">Conference</option><option value="research">Research Paper</option></select>
        </div>
        <p id="publication-count" class="result-count" aria-live="polite"></p>
        <div class="publication-list" id="publication-list">
            <article class="publication-card" data-category="international" data-search="explainable artificial intelligence healthcare decision systems international journal 2024"><span class="publication-type">International Journal</span><h2>Explainable AI for Healthcare Decision Support Systems</h2><p>Journal of Intelligent Computing Systems · 2024</p><div class="publication-meta"><span>DOI: 10.0000/demo.2024.001</span><span>Authors: A. Rao, M. Iyer</span></div></article>
            <article class="publication-card" data-category="national" data-search="predictive analytics education student performance national journal 2023"><span class="publication-type">National Journal</span><h2>Predictive Analytics for Improving Student Performance</h2><p>Indian Journal of Educational Technology · 2023</p><div class="publication-meta"><span>DOI: 10.0000/demo.2023.014</span><span>Authors: A. Rao, S. Nair</span></div></article>
            <article class="publication-card" data-category="conference" data-search="fairness bias machine learning conference 2023"><span class="publication-type">Conference Publication</span><h2>Evaluating Fairness and Bias in Machine Learning Models</h2><p>International Conference on Responsible Computing · 2023</p><div class="publication-meta"><span>DOI: 10.0000/demo.2023.027</span><span>Authors: A. Rao, P. Mehta</span></div></article>
            <article class="publication-card" data-category="research" data-search="cloud software architecture quality research paper 2022"><span class="publication-type">Research Paper</span><h2>A Scalable Architecture for Cloud-Based Learning Platforms</h2><p>Research Advances in Software Engineering · 2022</p><div class="publication-meta"><span>DOI: 10.0000/demo.2022.039</span><span>Authors: A. Rao, K. Das</span></div></article>
            <article class="publication-card" data-category="international" data-search="natural language processing academic feedback international journal 2021"><span class="publication-type">International Journal</span><h2>Natural Language Processing for Academic Feedback Analysis</h2><p>International Journal of Applied Computing · 2021</p><div class="publication-meta"><span>DOI: 10.0000/demo.2021.052</span><span>Authors: A. Rao, R. Singh</span></div></article>
            <article class="publication-card" data-category="conference" data-search="privacy preserving educational analytics conference 2020"><span class="publication-type">Conference Publication</span><h2>Privacy-Preserving Analytics in Educational Environments</h2><p>National Conference on Emerging Technologies · 2020</p><div class="publication-meta"><span>DOI: 10.0000/demo.2020.063</span><span>Authors: A. Rao, T. Joseph</span></div></article>
        </div>
        <p class="empty-state" id="publication-empty" hidden>No publications match your search.</p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

