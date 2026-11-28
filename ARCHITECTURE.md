# Architecture

WordPress stores `kis_concert` entries and links them to `kis_season` terms. Core supplies the editor, authorisation and REST endpoints for the content model.

WP-CLI reads an explicit JSON file containing a concerts array. Each item requires slug, title, season and body strings. Validation completes before writes. The command finds or creates the season and inserts a draft with escaped paragraph blocks. Repeat imports skip existing slugs. A failure can leave earlier imported drafts and a newly created term in place. Run imports serially in a fresh demo database.

The production theme uses the same identifiers. Use a separate local WordPress instance for the demo to avoid conflicts.
