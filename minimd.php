<?php

function MiniMD_replace(string $line, string $replace, string $tag){
    $occs = substr_count($line, $replace);
    if ($occs%2 == 1) $occs--; // Remove the last occurence because we don't want to start a tag to close it later.
    for ($i = 0; $i < $occs; $i++){
        $rep = ($i%2==0?"<":"</").$tag.">";
        if ($tag == "bi") {
            $rep = $i%2==0?"<i><b>":"</b></i>";
        }

        $line = preg_replace("/".preg_quote($replace)."/", $rep, $line, 1);
    }
    return $line;
}

function MiniMD_parseline(string $line, $i, bool &$insidecode){

        ///////////////////////// MULTILINE CODE (INSIDE)
        // We parse code before headers to end it, but after to start it, because you can't start a code block in a header.
        // Realistically i wouldnt ever write markdown that does that but still
        if ($insidecode) {
            if (str_contains($line, "```")){
                $insidecode = false;
                $pos = strpos($line, "```");
                $codeend = substr($line, 0, $pos);
                $rest = substr($line, $pos+3);
                return $codeend."</code></pre>".MiniMD_parseline($rest, $i, $insidecode);
            }
            return $line."\n";
        }


        ////////////////////////// INIT
        if (strlen($line) == 0) return "<br>";

        $linestart = "";
        $curline = $line;
        $lineend = "<br>";

        ///////////////////////// HEADER
        $header_level = 0;
        $header_charcount = 0;
        while ($line[$header_charcount] == "#"){
            $header_level++;
            $header_charcount++;
            if ($header_charcount >= strlen($line)) break;
        }
        if ($header_charcount >= strlen($line) || $line[$header_charcount] != " ") $header_level = 0;
        if ($header_level > 0 && $header_level < 7) {
            $linestart .= "<h".$header_level.">";
            $curline = substr($line, $header_level);
            $lineend = "</h".$header_level.">"; // Remove <br> for headers.
        }

        ///////////////////////// MULTILINE CODE 
        // As said before, we start multiline code after parsing headers
        if (str_contains($line, "```")){
            $insidecode = true;
            $pos = strpos($line, "```");
            $rest = substr($line, $pos+3);
            $rest = trim($rest);
            $curline = preg_replace("/```.*/", "<pre><code".($rest != "" ? " class=\"lang-".$rest."\"" :"").">", $line, 1);
            return $curline;
        }

        ///////////////////////// TEXT
        // Parsing order : 
        // We don't really care about it, except that bold and italic use the same character.
        // This could end on conflicts, so we need to hardcode it to parse ***, then **, then *.
        // Since *** is 2 things, we need to pass a different string that's hardcoded to do 2 things.
        $curline = MiniMD_replace($curline, "***", "bi");
        $curline = MiniMD_replace($curline, "**", "b");
        $curline = MiniMD_replace($curline, "*", "i");
        $curline = MiniMD_replace($curline, "__", "u");
        $curline = MiniMD_replace($curline, "~~", "s");
        $curline = MiniMD_replace($curline, "`", "code");

        return $linestart.$curline.$lineend;
}

function MiniMD_parse(string $text) {
        
    $finaltext = "";

    $lines = explode("\n", $text);

    $insidecode = false;

    foreach ($lines as $i => $line) {
        $finaltext.=MiniMD_parseline($line, $i, $insidecode);
    }

    return $finaltext;
}

?>