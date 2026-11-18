<?php

include "minimd.php";

echo(MiniMD_parse("# Hello `line of code in header`
## My **name** is 
### ~~What~~
#### My __name__ is 
##### *who*
This is inline `code`, yeah
```js
this is multiline code
with the js attribute
```
~~strike~~ __underline__ *italic* **bold** ***boldalic*** ***__~~a lot of things~~__***
"));

?>