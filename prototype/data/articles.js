// Real article content only. Shape: { id, title, topic, intro, image (optional URL, '' for none), author, date (YYYY-MM-DD), sections: [{ id, heading, body (array of paragraph strings) }], productId }
// Draft topics assigned by Claude.
window.ARTICLES = [
  { id: 'how-to-read-a-lab-report', title: 'How to read a lab report', topic: 'Lab reports', intro: '', author: '', date: '', sections: [], productId: null },
  { id: 'how-to-store-peptides', title: 'How to store peptides', topic: 'Storage', intro: '', author: '', date: '', sections: [], productId: null },
  // Draft titles written by Claude, pending real copy.
  { id: 'what-peptide-purity-means', title: 'What peptide purity means', topic: 'Lab reports', intro: '', author: '', date: '', sections: [], productId: null },
  { id: 'reading-hplc-and-mass-spec-results', title: 'Reading HPLC and mass spec results', topic: 'Lab reports', intro: '', author: '', date: '', sections: [], productId: null },
  { id: 'lab-supplies-for-peptide-research', title: 'Lab supplies for peptide research', topic: 'Lab supplies', intro: '', author: '', date: '', sections: [], productId: null }
];

// Draft glossary written by Claude, pending owner review.
window.LAB_TERMS = [
  { term: 'HPLC', text: 'High-performance liquid chromatography. Separates a sample to measure its purity.' },
  { term: 'Mass spectrometry', text: "Measures molecular mass to confirm the peptide's identity." },
  { term: 'Purity', text: 'The share of the sample that is the target peptide, shown as a percentage.' },
  { term: 'Lyophilised', text: 'Freeze-dried into a powder for stable storage and shipping.' },
  { term: 'Batch number', text: 'The code that links a vial to its lab report.' },
  { term: 'Certificate of analysis', text: "The lab document that records a batch's test results." }
];
