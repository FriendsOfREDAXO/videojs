<?php

$file = rex_addon::get('videojs')->getPath('README.md');
[$toc, $content] = rex_markdown::factory()->parseWithToc((string) rex_file::get($file), 2, 3);
$fragment = new rex_fragment();
$fragment->setVar('content', $content, false);
$fragment->setVar('toc', $toc, false);
echo $fragment->parse('core/page/docs.php');
