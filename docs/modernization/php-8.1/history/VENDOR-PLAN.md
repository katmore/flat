> Superseded by the [vendor audit](../notes/VENDOR-AUDIT.md). This is the maintainer's own
> earlier plan for splitting flat's vendored libraries into a separate repository, kept for the
> record. It was `src/flat/vendor/github-publishing-plan.txt` and moved here in MOD-404. The
> text below is the original, unchanged.

# Plan: publish the vendored libraries separately

```text
remove all vendor libs (including this folder) from flat-master

place into a new repository flat-vendor

the flat-vendor repo has the following structure:

   all packages we have in vendor in flat-master currently
      flat/src/vendor/erusev/* (parsedown lib for \flat\core\md\convert)
      flat/src/vendor/neitanod/* (utf8 handling lib for \flat\core\util\utf8)
      flat/src/vendor/tedious/* (js minifier lib only used by \flat\deploy\minify in 'flat' repo)
   
   all packages that are 100% dependant on above packages
      flat/src/core/util/utf8.php (\flat\core\util\utf8 class) -completed phpDoc preparation
      flat/src/core/md (\flat\core\md\convert class and its exclusive dependancies within namespace) -phpDoc already done
```
