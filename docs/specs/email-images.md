# Email template images

## What and why

The images used by the CISMed email templates are published by the landing at
`https://cismed.mx/email/<name>`, where email clients load them (Gmail through its image proxy).

## Rules

- The `email/` directory is permanent: emails already sent keep requesting these addresses. Never
  delete it, rename a file or move it.
- The files are copied as they are: no renaming, converting or recompressing.
- Each address answers over HTTPS with `200` and `Content-Type: image/png`, with no authentication,
  redirect or referer blocking. A future server rule must leave `/email/` out.
- A new image gets a new name. An existing file is not replaced, since sent emails would change.

## Files

- `5e8b14c22b8ec702122afe64.png`
- `5e8b17962b8ec7020d7c2f85.png`
- `5e8b26302b8ec702cb21e466.png`
- `5e8b26302b8ec7030c124954.png`
- `6ad1469b2844af07e4c8ada6.png`
- `6b28a1d5cd8fadae6a365452.png`
