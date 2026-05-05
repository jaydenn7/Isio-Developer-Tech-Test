# Isio Developer Technical Test

## A Few Notes

### Structure
As it's a technical test I wanted to demonstrate sufficient knowledge & experience with SOLID principles, hence the
`Concerns` folder and the abstraction of all the core logic. It also helped keep everything swappable and testable.

I also wanted to optimise for future developer experience, so that in theory, a future developer only has to update
the `Inventory` class and maybe add a new `Strategy` if required

### Patterns
I'd recently used the Strategy Pattern in a codebase at my current company so it was fresh in my head and I figured it
would be a good fit for this test

I debated using flags such as `is_legendary` and `appreciates_in_value` instead of explicitly hardcoding item names to
behaviour but decided against it due to not being allowed to alter the `Item` class. I also debated using more generic
names than say `BackstagePassStrategy` but kept as is for the sake of brevity
