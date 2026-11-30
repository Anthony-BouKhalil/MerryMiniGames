<?php

namespace Aschmelyun\Cleaver\Engines;

use Aschmelyun\Cleaver\Compilers\JsonCompiler;
use Aschmelyun\Cleaver\Compilers\MarkdownCompiler;
use Aschmelyun\Cleaver\Engines\FileEngine;

class ContentEngine
{

    public static function generateContent(FileEngine $fileEngine, ?string $pageBuildOverride = null): array
    {
        $content = [];
        foreach($fileEngine->getContentFiles($pageBuildOverride) as $contentFile) {
            $compiler = null;
            $ext = pathinfo($contentFile, PATHINFO_EXTENSION);
            switch($ext) {
                case 'json':
                    $compiler = new JsonCompiler($contentFile);
                    break;
                case 'md':
                case 'markdown':
                    $compiler = new MarkdownCompiler($contentFile);
                    break;
                default:
                    break;
            }

            if($compiler && $compiler->checkContent(false)) {
                $content[] = $compiler->json;
            }
        }

        return $content;
    }

}