# Brief: How to check a phone's IMEI registration in Bangladesh

- **Page job:** let a buyer confirm, before paying, that a phone will work on Bangladeshi networks.
- **Section:** Outer, supports core `electronics/mobile` (attributes *Registration*, *Condition*).
- **Central entity:** mobile phone IMEI. **Primary predicate:** check / verify.
- **Attributes:** IMEI (15 digits, two on dual-SIM), NEIR registration status, phone condition (new official, new unofficial,
  used, refurbished), warranty source.
- **Relationships:** NEIR → records → legal IMEIs; unregistered IMEI → can be blocked from → networks; unofficial phone → carries →
  seller's warranty, not the brand's.
- **Vector:** how to check (answer first) → what IMEI and NEIR are → step-by-step check → what to check per condition.
- **Must answer:** What if the IMEI is not registered? Can I check before meeting? Does an unofficial phone have a warranty?
- **Links:** parent → Mobile listings; sibling → Mobile Accessories listings.
- **Information gain:** the three-way match (screen, box, settings) and the per-condition table.
