# MiniMD
A miniature markdown-to-html parser. Does not support all markdown features and ignores like half the conventions, but i made this for my own use case.

Supports : 
- Headers (h1 to h6)
- Bold, Italic, Strikethrough, Underlined text, and any combination of these
- Inline code (to `<code>`)
- Multiline code (to `<pre><code class="lang-[lang]">`)

Unlike regular markdown parsers/renderers, a newline is done on every, well, new line, instead of manually having to put `<br>` or \ at the end of lines.

### TODO
- Images
- Lists (so i can display this readme in it!)
- Numbered lists (maybe)