# Gilded Rose Kata - PHP

This directory contains a refactored PHP implementation of the Gilded Rose kata.
The goal was to preserve the existing observable behavior, make the code easier to
maintain, and then add support for `Conjured` items.

## Business rules covered

- Normal items lose 1 quality per day.
- Once the sell-by date has passed, normal items lose 2 quality per day.
- `Aged Brie` increases in quality over time (and increases faster after the sell-by date).
- `Sulfuras, Hand of Ragnaros` is legendary: its sell-in and quality never change.
- `Backstage passes to a TAFKAL80ETC concert` increase in quality as the concert approaches:
  - +1 when there are more than 10 days left
  - +2 when there are 10 days or less
  - +3 when there are 5 days or less
  - quality drops to 0 after the concert
- Quality is never negative and never above 50 (except `Sulfuras`, which remains 80).
- `Conjured` items degrade twice as fast as normal items:
  - -2 quality per day before the sell-by date
  - -4 quality per day after the sell-by date
  - quality never drops below 0

## Architecture

The refactoring keeps the original public API used by the kata:

- `GildedRose::__construct(array $items)`
- `GildedRose::updateQuality(): void`
- `Item` remains unchanged (public properties, constructor, `__toString()`), as required.

The nested conditionals in `GildedRose` were replaced by small, focused classes:

- `ItemUpdater` — interface for daily updates.
- `BaseItemUpdater` — shared daily flow (update quality, decrease sell-in, apply expired-day rule) and quality bounds.
- `DegradingItemUpdater` — normal/conjured degradation with a configurable daily rate.
- `AgedBrieUpdater` — aging behavior.
- `BackstagePassUpdater` — concert pass rules.
- `SulfurasUpdater` — no-op for legendary items.
- `ItemUpdaterFactory` — selects the updater by item name (and treats names starting with `Conjured` as conjured).

`GildedRose` now only orchestrates updates and validates that inventory entries are `Item` instances.
Quality changes are centralized in `BaseItemUpdater` to avoid duplicated bounds logic and keep side effects explicit.

## Design notes

- **No `Item` changes:** the kata constraint is respected.
- **Explicit naming/constants:** thresholds and quality limits are named (e.g. max quality, backstage thresholds).
- **Single responsibility:** dispatch, daily flow, and item-specific rules are separated.
- **Small surface area:** no framework, no extra infrastructure; just plain PHP classes.
- **Invalid input:** `updateQuality()` throws `InvalidArgumentException` if a non-`Item` entry is passed. Item names are treated as-is (the historical kata data does not require rejecting empty names).
- **Conjured handling:** implemented via `DegradingItemUpdater($dailyDegradationRate = 2)`, reusing the same degradation logic.

### Difference vs. the Java reference (Ryan)

The structure is intentionally similar (factory + updaters), but adapted to PHP:

- PHP uses `declare(strict_types=1)`, typed properties/parameters, and `str_starts_with`.
- The factory stores updaters in a simple map and uses a dedicated conjured updater instance.
- No Java-specific constructs (packages, annotations, `Objects.requireNonNull` style API).
- The PHP version keeps the existing Composer/PHPUnit/ApprovalTests toolchain of this repository.

## Tests

Characterization tests were written before refactoring:

- PHPUnit tests cover normal items, `Aged Brie`, `Sulfuras`, backstage pass boundaries (including 10/5/0 days),
  sell-date transitions, quality bounds, multi-item updates, and multi-day evolution.
- Conjured behavior was first characterized as the legacy (incorrect) behavior, then replaced by the correct behavior
  after the refactor was safe.
- Approval (golden master) tests lock a representative historical fixture and a dedicated conjured fixture.
  The golden masters are fixed expected outputs and are not regenerated to hide regressions.

## Run

Install dependencies (if needed):

```bash
composer install
```

Run the test suite:

```bash
composer tests
```

Run static analysis:

```bash
composer phpstan
```

Check code style (ECS / PSR-12):

```bash
composer check-cs
```

Auto-fix code style issues:

```bash
composer fix-cs
```

Run the text fixture (optional):

```bash
php fixtures/texttest_fixture.php 30
```
