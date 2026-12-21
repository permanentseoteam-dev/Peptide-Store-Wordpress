// DEMO DATA for previewing the prototype. Loads only while data/products.js is empty.
// Delete this file and its <script> tags before launch.
if (!window.PRODUCTS || !window.PRODUCTS.length) {
  window.PRODUCTS = [
    {
      id: 'bpc-157', name: 'BPC-157', category: 'single', form: 'Lyophilised powder',
      variants: [{ size: '5mg', price: 24 }, { size: '10mg', price: 39 }],
      description: 'Lyophilised powder in a sealed 3ml vial. For laboratory research use only.',
      image: '', bestSeller: true, isNew: false, inStock: true,
      lab: { purity: '99.2%', batch: 'PSU-2411-07', method: 'HPLC / MS', testedBy: '', date: '2026-02-14' },
      storage: 'Store at -20°C, away from light.'
    },
    {
      id: 'tb-500', name: 'TB-500', category: 'single', form: 'Lyophilised powder',
      variants: [{ size: '5mg', price: 32 }, { size: '10mg', price: 54 }],
      description: 'Lyophilised powder in a sealed 3ml vial. For laboratory research use only.',
      image: '', bestSeller: true, isNew: false, inStock: true,
      lab: { purity: '98.8%', batch: 'PSU-2411-12', method: 'HPLC / MS', testedBy: '', date: '2026-02-20' },
      storage: 'Store at -20°C, away from light.'
    },
    {
      id: 'ghk-cu', name: 'GHK-Cu', category: 'single', form: 'Lyophilised powder',
      variants: [{ size: '50mg', price: 28 }, { size: '100mg', price: 46 }],
      description: 'Lyophilised powder in a sealed 10ml vial. For laboratory research use only.',
      image: '', bestSeller: false, isNew: true, inStock: true,
      lab: { purity: '99.5%', batch: 'PSU-2503-03', method: 'HPLC / MS', testedBy: '', date: '2026-03-18' },
      storage: ''
    },
    {
      id: 'ipamorelin', name: 'Ipamorelin', category: 'single', form: 'Lyophilised powder',
      variants: [{ size: '2mg', price: 18 }, { size: '5mg', price: 33 }, { size: '10mg', price: 58 }],
      description: 'Lyophilised powder in a sealed 3ml vial. For laboratory research use only.',
      image: '', bestSeller: true, isNew: false, inStock: true,
      lab: { purity: '99.0%', batch: 'PSU-2412-05', method: 'HPLC / MS', testedBy: '', date: '2026-01-29' },
      storage: 'Store at -20°C, away from light.'
    },
    {
      id: 'cjc-1295-no-dac', name: 'CJC-1295 (no DAC)', category: 'single', form: 'Lyophilised powder',
      variants: [{ size: '2mg', price: 22 }, { size: '5mg', price: 41 }],
      description: 'Lyophilised powder in a sealed 3ml vial. For laboratory research use only.',
      image: '', bestSeller: false, isNew: false, inStock: false,
      lab: { purity: '98.6%', batch: 'PSU-2412-09', method: 'HPLC / MS', testedBy: '', date: '2026-02-03' },
      storage: 'Store at -20°C.'
    },
    {
      id: 'epitalon', name: 'Epitalon', category: 'single', form: 'Lyophilised powder',
      variants: [{ size: '10mg', price: 29 }, { size: '50mg', price: 94 }],
      description: 'Lyophilised powder in a sealed 3ml vial. For laboratory research use only.',
      image: '', bestSeller: false, isNew: true, inStock: true,
      lab: { purity: '99.3%', batch: 'PSU-2506-02', method: 'HPLC / MS', testedBy: '', date: '2026-05-11' },
      storage: ''
    },
    {
      id: 'bpc-157-tb-500', name: 'BPC-157 + TB-500', category: 'blend', form: 'Lyophilised powder',
      variants: [{ size: '5mg + 5mg', price: 52 }, { size: '10mg + 10mg', price: 89 }],
      description: 'Lyophilised blend in a sealed 5ml vial. For laboratory research use only.',
      image: '', bestSeller: true, isNew: false, inStock: true,
      lab: { purity: '98.9%', batch: 'PSU-2504-14', method: 'HPLC / MS', testedBy: '', date: '2026-04-07' },
      storage: 'Store at -20°C, away from light.'
    },
    {
      id: 'cjc-1295-ipamorelin', name: 'CJC-1295 + Ipamorelin', category: 'blend', form: 'Lyophilised powder',
      variants: [{ size: '5mg + 5mg', price: 48 }, { size: '10mg + 10mg', price: 82 }],
      description: 'Lyophilised blend in a sealed 5ml vial. For laboratory research use only.',
      image: '', bestSeller: false, isNew: true, inStock: true,
      lab: { purity: '99.1%', batch: 'PSU-2507-04', method: 'HPLC / MS', testedBy: '', date: '2026-06-02' },
      storage: ''
    },
    {
      id: 'ghk-cu-bpc-157', name: 'GHK-Cu + BPC-157', category: 'blend', form: 'Lyophilised powder',
      variants: [{ size: '50mg + 10mg', price: 64 }],
      description: 'Lyophilised blend in a sealed 10ml vial. For laboratory research use only.',
      image: '', bestSeller: false, isNew: false, inStock: true,
      lab: { purity: '98.7%', batch: 'PSU-2504-21', method: 'HPLC / MS', testedBy: '', date: '2026-04-22' },
      storage: 'Store at -20°C, away from light.'
    },
    {
      id: 'bacteriostatic-water', name: 'Bacteriostatic water', category: 'supplies',
      variants: [{ size: '10ml', price: 8 }, { size: '30ml', price: 15 }],
      description: 'Sterile water with 0.9% benzyl alcohol in a sealed multi-use vial. For laboratory use only.',
      image: '', bestSeller: true, isNew: false, inStock: true,
      lab: {},
      storage: 'Store at room temperature.'
    },
    {
      id: 'sterile-glass-vials', name: 'Sterile glass vials', category: 'supplies',
      variants: [{ size: '10 pack', price: 12 }],
      description: 'Clear borosilicate glass vials with rubber stoppers and aluminium caps. For laboratory use only.',
      image: '', bestSeller: false, isNew: false, inStock: true,
      lab: {},
      storage: ''
    },
    {
      id: 'pipette-tips', name: 'Pipette tips', category: 'supplies',
      variants: [{ size: '96 pack', price: 9 }],
      description: 'Sterile 200µl pipette tips in a racked box. For laboratory use only.',
      image: '', bestSeller: false, isNew: false, inStock: true,
      lab: {},
      storage: 'Store at room temperature.'
    }
  ];
}
