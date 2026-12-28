# Email template images

## What and why

The images used by the CISMed email templates are published by the landing at
`https://cismed.mx/email/<name>`, where email clients load them (Gmail through its image proxy).

## Rules

- The `email/` directory is permanent: emails already sent keep requesting these addresses. No
  deployment deletes it, renames a file or moves it; only the owner removes or replaces an image.
- The files are copied as they are: no renaming, converting or recompressing.
- Each address answers over HTTPS with `200` and `Content-Type: image/png`, with no authentication,
  redirect or referer blocking. A future server rule must leave `/email/` out.
- Replacing an image keeps its name, and also changes what emails already sent show.
- The deployment does not delete files: a removed image is also deleted on the hosting by hand.

## Files

- `5e8b17962b8ec7020d7c2f85.png`
- `5e8b26302b8ec702cb21e466.png`
- `5e8b26302b8ec7030c124954.png`
- `6ad1469b2844af07e4c8ada6.png`
- `6b28a1d5cd8fadae6a365452.png`
