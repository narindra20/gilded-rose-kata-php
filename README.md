# Gilded Rose Kata (PHP)

Refactoring of the Gilded Rose kata: we change the shape of the code without changing what it does.
`Item` is left untouched, as the kata requires.

## Run the tests

    composer install
    vendor/bin/phpunit

## Approach

| Step | Goal | Result |
|---|---|---|
| 1. Safety net | Freeze the existing behaviour | Characterization tests and a 30-day golden master |
| 2. Mechanical cleanup | Constants and helpers | Named values and quality bounds |
| 3. Decomposition | Short methods, guard clauses | One function, one level |
| 4. Polymorphism | One class per item type | `ItemUpdater` and its implementations |
| 5. Conjured | New rule, tests first | Failing tests, then implementation |
| 6. Finishing touches | Duplication, errors, documentation | `BaseItemUpdater`, `DegradingItemUpdater`, `ItemUpdaterFactory`, validation |

Tests pass before and after every step.

## Structure

- `GildedRose`: loops over the items and delegates.
- `ItemUpdaterFactory`: picks the updater from the item name.
- `BaseItemUpdater`: quality bounds (0 to 50) and shared helpers.
- `DegradingItemUpdater`: items that lose quality (rate 1, or 2 for Conjured).
- `AgedBrieUpdater`, `BackstagePassesUpdater`, `SulfurasUpdater`: rules specific to each type.

Adding an item type: one class and one line in the factory.

## The six principles

1. **Naming**: `MAX_QUALITY`, Backstage thresholds and item names are constants.
2. **Split into functions**: each method does one thing.
3. **Control side effects**: partial, `Item` is mutable because the kata requires it.
4. **Prefer immutability**: partial, same reason; constants and `final` classes.
5. **Handle errors**: a `null` item or an item without a name is rejected at construction (`InvalidArgumentException`).
6. **Avoid duplication**: bounds and helpers live in `BaseItemUpdater`; Normal and Conjured are merged.

## Regenerate the golden master

After an intended behaviour change: rename `*.received.txt` to `*.approved.txt` in
`tests/approvals/`, then check with `git diff` that only the expected lines changed.

## Limitations

Conjured items are recognised by their exact name (`Conjured Mana Cake`). Any other name
starting with "Conjured" would be treated as a normal item.
