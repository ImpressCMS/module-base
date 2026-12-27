# module-base
A ImpressCMS module base template repository to start with

## Repository structure
- `src/` — the module files (copy the contents of this folder to `modules/<name>/` in your ImpressCMS installation)
- `docs/` — documentation, changelog, license and installation notes
- `bin/build-release.php` — builds the release zip
- `.github/workflows/release-build.yml` — attaches the zip to every published release

## Releasing
1. Set `version` (and `status_version`) in `src/icms_version.php` and add the changes to the changelog. Merge to the default branch.
2. On GitHub, create a new release with a new tag and publish it.
3. The `Build release zip` workflow (`.github/workflows/release-build.yml`) runs `php bin/build-release.php` and attaches `<name>-<version>[-<status>].zip` to the release.

The zip name comes from `src/icms_version.php`, not from the tag, so update the version before you publish the release. The zip contains `modules/<name>/` with the contents of `src/`, plus `docs/`, and the root `LICENSE`, `README.md` and `CHANGELOG.md` when they exist. Folders in `stub/` (for example a redirect stub for a renamed module) are added as `modules/<folder>/`.

To build the zip locally, run `php bin/build-release.php` (needs the PHP zip extension). The result is written to `dist/`. The script works from its own location, so it needs no configuration:
- the module name is the repository folder name (a leading `impresscms-module-` is dropped); override it with `--name=<dirname>`
- `--exclude=<path in src/>` leaves a file or folder out of the zip; repeat it for more paths
