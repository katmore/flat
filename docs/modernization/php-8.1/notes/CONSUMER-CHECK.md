# Public sample application

Static scan of flat-webapp's remote php-8.1 at 6325d8b (2026-11-29).
The branch exists and currently has PHP 8.0 code/configuration. This corrects
the earlier review/handoff observation that there was no PHP 8.1 app branch.

No collection Iterator type hints/checks, direct iterator calls, or overrides
of the affected ArrayAccess/DOM methods were found in app/ or web/.
ViewTmpl and WidgetTmpl extend flat\\tmpl; their get_data methods are unaffected
by the proposed native return types on flat\\tmpl\\data.

Neither proposed collection design requires a matching application-code change
in this scan. This does not cover private consumers or prove runtime behavior.
The app still needs its PHP requirement/platform/runtime, Flat release constraint
and dependency locks advanced, followed by HTTP integration. Its four PHP 8.0
advisory exceptions can be removed after patched dependency resolution is verified.
No app source or configuration was changed for this hypothetical impact check.
