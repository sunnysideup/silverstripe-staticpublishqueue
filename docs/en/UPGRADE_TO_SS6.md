# Upgrading to Silverstripe CMS 6

## Requirements

⚠️ **BREAKING CHANGE:** Silverstripe CMS 4 and 5 are no longer supported.

- `silverstripe/recipe-cms`: `^4.0 || ^5.0` → `^6.0`
- `symbiote/silverstripe-queuedjobs`: `*` → `^6.0`
- Remove `phpunit/phpunit` (`^5.7`) from `require-dev`. PHPUnit now comes in through the Silverstripe framework dev dependencies.

🚨 **CRITICAL REVIEW REQUIRED: `branch-alias` in `composer.json` is still `4.x-dev`. Update it to match the release line, or Composer will resolve this branch as 4.x.**

## BuildTask API changes

### `StaticCacheFullBuildTask`

⚠️ **BREAKING CHANGE:** The task now follows the SS6 `BuildTask` API.

- Replace `run(HTTPRequest $request): bool` with `protected execute(InputInterface $input, PolyOutput $output): int`.
- Return `Command::SUCCESS` or `Command::FAILURE` instead of `true`/`false`. Update any code that calls the task and checks a boolean result.
- Read request parameters with `$input->getOption('startAfter')`, not `$request->getVar('startAfter')`.
- Declare options in `getOptions()` using `InputOption`.
- The task now defines `$commandName` (`StaticCacheFullBuildTask`), `$title` and `$description`.
- If you subclass this task and override `run()`, move that logic to `execute()`.

⚠️ **BREAKING CHANGE:** `startAfter` is now declared as `InputOption::VALUE_REQUIRED`. Pass it with a value in the format `HHmm`, e.g. `--startAfter=1300`. Update cron entries and scripts that call the task from the CLI. Check any web-triggered calls that use `?startAfter=1300`.

🚨 **CRITICAL REVIEW REQUIRED: `log()` still echoes directly instead of writing to `PolyOutput`.** It works, but it is not idiomatic SS6 and output will not go through the task's output handling. Switch it to `$output->writeln()`.

🚨 **CRITICAL REVIEW REQUIRED: The `startAfter` option description is a placeholder (`'do something specific'`).** Replace it with a real description, e.g. "Start time in HHmm format, e.g. 1300".

## Security

- `FilesystemPublisher` now wraps paths in `escapeshellarg()` for the `rm`, `gzip` and `chmod` calls used when compressing published files. This fixes a shell injection risk. No action is needed unless you override this method. If you do, apply the same escaping.

## Class and namespace changes

⚠️ **BREAKING CHANGE:** Update `use` statements in your own code and tests.

| Old | New |
| --- | --- |
| `SilverStripe\ORM\ArrayList` | `SilverStripe\Model\List\ArrayList` |
