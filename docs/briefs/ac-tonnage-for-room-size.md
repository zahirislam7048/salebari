# Brief: How many tons of AC do you need for your room?

- **Page job:** help a buyer pick the AC capacity for one room, and decide inverter or not.
- **Section:** Outer, supports core `electronics/cooling-heating` (attributes *AC capacity*, *Compressor*).
- **Central entity:** air conditioner. **Primary predicate:** choose (size). Secondary: compare (inverter vs non-inverter).
- **Attributes to resolve with values:** capacity (1 / 1.5 / 2 / 2.5 ton, BTU per hour), room size (sq ft), heat load
  factors (top floor, sun-facing windows, people, appliances, ceiling height), compressor type, installation items, warranty split.
- **Relationships to state:** room size → decides → tonnage; roof and sun → add → heat load; undersized AC → raises → bill and
  compressor wear; oversized AC → leaves → humidity; inverter → lowers → electricity use over long daily use.
- **Contextual vector:** size rule → size table → when to size up → what goes wrong → inverter choice → checks before buying.
- **Must answer:** Is 1.5 ton enough for 150 sq ft? What does "1 ton" mean? Does inverter always save money?
- **Links:** parent → Cooling & Heating listings; sibling → Home Appliance listings; back-link from the category's attribute rows.
- **Information gain:** heat-load adjustments for Bangladeshi flats (top floor, west sun) and the humidity effect of oversizing,
  which most size charts omit. Figures are labelled approximate.
