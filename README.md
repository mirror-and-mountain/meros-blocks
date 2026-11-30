# Meros Blocks

First-party query, menu and layout blocks for Meros themes.

## Documentation

- [Searchable Query, Masonry Query and dynamic mega menus](https://github.com/mirror-and-mountain/meros-docs/blob/main/packages/meros-blocks/README.md)
- [Dynamic block development](https://github.com/mirror-and-mountain/meros-docs/blob/main/framework/dynamic-blocks.md)
- [Package developer testing](https://github.com/mirror-and-mountain/meros-docs/blob/main/framework/testing/package-developers.md)

Detailed documentation is maintained in [meros-docs](https://github.com/mirror-and-mountain/meros-docs).

## Testing before a pull request or release

Run `composer test` and `composer test:integration` from a source checkout with
development dependencies. From a consuming theme, also run:

```sh
wp meros:test settings --all --provider=meros_blocks
wp meros:test views --all --provider=meros_blocks
```

These check package setting registration and view resolution/compilation in
isolated WordPress with a dedicated test database. Keep the block boot/rendering and query/menu regression suites:
the shared registration checks do not exercise block behavior. See the
[testing workflow](https://github.com/mirror-and-mountain/meros-docs/blob/main/framework/testing/README.md)
for setup and CI/release gates.

## License

MIT.
