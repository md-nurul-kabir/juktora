# Implementation decisions

- The requested product name, BD Knitwears, is the fresh-install site name and replaces only the untouched legacy default during upgrade. Existing administrator-edited site names are preserved.
- Fresh installs use the contact values supplied in the prompt. The address is stored verbatim as `1/11, Ahmed Nagar, Mirror, Dhaka-1216, Bangladesh`; existing contact values in a populated database are retained. All contact fields remain editable in Settings.
- The five required product categories are inserted before product migration backfill so legacy products keep a category foreign key. The category seeder is idempotent and can be run repeatedly.
- A custom Vue carousel is used instead of Embla so the project has no second carousel dependency. It handles responsive item counts, keyboard arrows, swipe, focus/hover pause, reduced motion, and optional autoplay.
- Rich text uses a local DOM allowlist sanitizer to keep the allowed editor markup and strip scripts, handlers, and unsafe protocols without adding a runtime package. If DOM is unavailable, a conservative strip-tags fallback is used.
- Demo records are deliberately generic, have no images, and use the explicit `Sample Client` placeholder. All are replaceable from the admin panel.
- Existing settings rows for the retired factory image keys are deleted with their files during upgrade. Other legacy/custom settings remain available under Advanced.
- Removing the legacy production-equipment table is intentionally irreversible for its existing records; the down migration recreates an empty table. The old `menswear` and `womenswear` categories both map to `Garments`, so a rollback cannot reconstruct that distinction.
- The prompt requests per-phase commits, but the workspace policy exposes `.git` as read-only. No commit can be created from this environment.
