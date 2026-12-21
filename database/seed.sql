-- Demonstration Sample Data for Academic Profile Website
-- NOTE: All records below are illustrative demonstration data only.
-- Uses INSERT OR IGNORE so re-running never creates duplicates or overwrites existing records.

INSERT OR IGNORE INTO publications (title, authors, publication_type, journal_name, publication_year, doi, publication_url) VALUES
(
    'Explainable AI for Healthcare Decision Support Systems',
    'A. Rao, M. Iyer',
    'International Journal',
    'Journal of Intelligent Computing Systems (Demo)',
    2024,
    '10.0000/demo.2024.001',
    'https://doi.org/10.0000/demo.2024.001'
),
(
    'Human-Centered Evaluation of Transparent Classroom Analytics',
    'A. Rao, V. Kulkarni, S. Menon',
    'International Journal',
    'International Journal of Educational AI (Demo)',
    2024,
    '10.0000/demo.2024.018',
    'https://doi.org/10.0000/demo.2024.018'
),
(
    'Predictive Analytics for Improving Student Performance',
    'A. Rao, S. Nair',
    'National Journal',
    'Indian Journal of Educational Technology (Demo)',
    2023,
    '10.0000/demo.2023.014',
    'https://doi.org/10.0000/demo.2023.014'
),
(
    'Evaluating Fairness and Bias in Machine Learning Models',
    'A. Rao, P. Mehta',
    'Conference',
    'International Conference on Responsible Computing (Demo)',
    2023,
    '10.0000/demo.2023.027',
    'https://doi.org/10.0000/demo.2023.027'
),
(
    'A Scalable Architecture for Cloud-Based Learning Platforms',
    'A. Rao, K. Das',
    'Research Paper',
    'Research Advances in Software Engineering (Demo)',
    2022,
    '10.0000/demo.2022.039',
    'https://doi.org/10.0000/demo.2022.039'
),
(
    'Natural Language Processing for Academic Feedback Analysis',
    'A. Rao, R. Singh',
    'International Journal',
    'International Journal of Applied Computing (Demo)',
    2021,
    '10.0000/demo.2021.052',
    'https://doi.org/10.0000/demo.2021.052'
),
(
    'Privacy-Preserving Analytics in Educational Environments',
    'A. Rao, T. Joseph',
    'Conference',
    'National Conference on Emerging Technologies (Demo)',
    2020,
    '10.0000/demo.2020.063',
    'https://doi.org/10.0000/demo.2020.063'
),
(
    'Foundations of Trustworthy Computing for Undergraduate Curricula',
    'A. Rao, N. Deshmukh',
    'Book Chapter',
    'Handbook of Modern Computer Science Pedagogy (Demo)',
    2022,
    '10.0000/demo.2022.081',
    'https://doi.org/10.0000/demo.2022.081'
);

INSERT OR IGNORE INTO patents (patent_title, patent_number, inventors, filing_date, publication_date, status, description) VALUES
(
    'Adaptive Learning Recommendation Engine',
    'IN-DEMO-2024-001234',
    'Dr. Asha Rao; M. Iyer',
    '2021-03-12',
    '2022-09-18',
    'Granted',
    'A system that adapts learning pathways using learner engagement patterns, topic difficulty calibration, and longitudinal assessment performance trends.'
),
(
    'Privacy-Aware Campus Analytics Framework',
    'IN-DEMO-2023-004567',
    'Dr. Asha Rao; S. Nair',
    '2022-07-24',
    '2023-02-10',
    'Published',
    'A modular analytics framework for aggregated campus insights that minimizes personal data exposure through differential aggregation and auditable access logs.'
),
(
    'Explainable Diagnostic Assistant',
    'IN-DEMO-2025-006789',
    'Dr. Asha Rao; P. Mehta',
    '2025-01-09',
    NULL,
    'Under Review',
    'An explainable decision-support assistant designed to provide traceable, evidence-linked reasoning chains for recommended diagnostic review actions.'
),
(
    'Automated Rubric Alignment Tool for Academic Assessments',
    'IN-DEMO-2024-009102',
    'Dr. Asha Rao; K. Das',
    '2024-05-14',
    '2024-11-28',
    'Published',
    'A software workflow that maps course outcomes and rubric descriptors to exam questions to streamline outcome-based education compliance checks.'
);

INSERT OR IGNORE INTO achievements (title, organisation, achievement_year, description, category) VALUES
(
    'Best Faculty Mentor Award',
    'Demo University of Technology',
    2024,
    'Recognized for excellence in mentoring undergraduate capstone projects and encouraging student research publications.',
    'Award'
),
(
    'National AI Educators Workshop — Resource Person',
    'Academic Computing Consortium (Demo)',
    2024,
    'Delivered an invited hands-on session on teaching explainable artificial intelligence and model evaluation ethics.',
    'Workshop & Conference'
),
(
    'Advanced AI & Data Science Certification',
    'Professional Learning Academy (Demo)',
    2024,
    'Completed advanced coursework covering applied machine learning pipelines, model interpretability, and responsible deployment.',
    'Certification'
),
(
    'Principal Investigator — Responsible Analytics Grant',
    'University Research Council (Demo)',
    2023,
    'Led a multidisciplinary demonstration grant focused on transparent and privacy-aware educational data analytics.',
    'Research'
),
(
    'International Computing Conference — Session Chair',
    'ICRC Organizing Committee (Demo)',
    2023,
    'Chaired technical paper presentations in the trustworthy computing and fairness in machine learning track.',
    'Workshop & Conference'
),
(
    'Research Excellence Recognition',
    'Department of Computer Science & Engineering (Demo)',
    2022,
    'Honored for sustained scholarly contributions to applied artificial intelligence and software engineering research.',
    'Award'
),
(
    'Outcome-Based Education Certification',
    'Centre for Academic Development (Demo)',
    2022,
    'Completed faculty certification on curriculum mapping, Bloom taxonomy alignment, and continuous attainment assessment.',
    'Certification'
),
(
    'Doctoral Research Guide',
    'Demo University Research Board',
    2021,
    'Approved research supervisor guiding doctoral scholars in intelligent decision systems and educational technology (2021–Present).',
    'Leadership'
);
