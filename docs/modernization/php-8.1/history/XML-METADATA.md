> Completed KD-146 in MOD-388. Current work: [handoff](../active/SESSION-HANDOFF.md).

# XML structure metadata

_get_structure allocated a new node object on every property, discarding all
previous fields. The [strict PHP 8.1 probe](XML-BEFORE.log) reports only second
for an input with first and second. Actual data elements survive; the loss is
in the accompanying structural description.

Initialize node lazily once instead. The public encoder regression checks
four root fields, two nested object fields, two nested array fields, scalar
labels and an empty array with no extra node. All 66 encoder cases pass
(189 assertions). Source API signatures and actual data values are unchanged.
Consumers comparing/saving metadata bytes should review the expanded
structure description; see the [consumer ledger](../active/CONSUMER-IMPACT.md).
