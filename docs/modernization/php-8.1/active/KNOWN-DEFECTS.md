# Remaining decisions and checks

The runtime review findings KD-134 through KD-145 and the additional XML
metadata defect KD-146 are resolved. Completed evidence is in the
[review](../history/ADVERSARIAL-REVIEW.md),
[resolved work list](../history/KNOWN-DEFECTS.md) and
[XML record](../history/XML-METADATA.md).

## Release scope — Q72

The owner is deciding whether Authorize.Net retirement belongs in v2.81.0
or a later major. Keep the wrappers until that answer arrives. SDK 1.9.9
is required by their legacy classes; 2.0.4 removes them.

## Release and consumer verification

The [handoff](SESSION-HANDOFF.md) retains application/private-consumer
checks, the explicit real-sandbox check and the GitHub alert permission
limitation. The maintainer owns completion, tags/releases and master.

CodeCoverage 10 now counts five empty legacy methods omitted by the old
analyser. Their [measurement](../notes/TEST-COVERAGE.md) is recorded; all
previously measured methods retain hits.

Next identifiers: KD-147 and Q73.
