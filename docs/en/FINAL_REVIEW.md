## Fixed
- src/Task/StaticCacheFullBuildTask.php: `execute()` returned bool; now returns `Command::SUCCESS/FAILURE` (SS6 BuildTask signature). Removed unreachable return and unused HTTPRequest import.
- src/Task/StaticCacheFullBuildTask.php: added `$commandName`, `$title`, `$description`; `startAfter` option changed from VALUE_NONE to VALUE_REQUIRED so it accepts a value.
- src/Publisher/FilesystemPublisher.php: wrapped paths in `escapeshellarg()` for `rm`/`gzip`/`chmod` calls (shell injection hardening).

## ⚠️ Upgrade work still to do
- src/Task/StaticCacheFullBuildTask.php: `log()` still echoes directly rather than using `PolyOutput`; works but is not idiomatic SS6.
- composer.json: `branch-alias` still `4.x-dev`; update to match the release line.
