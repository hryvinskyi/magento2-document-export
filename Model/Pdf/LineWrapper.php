<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

/**
 * Breaks a text into the lines of a column, by the width each line is drawn at
 *
 * The text is made safe to draw first: bytes that are no UTF-8 are replaced, a tab becomes a space and every other
 * control character is dropped, so nothing in a text the store or a customer wrote reaches the page as anything but
 * characters. A line break in the text starts a new line; an empty line stays. Words go onto a line while it is
 * wide enough, and a word wider than the whole column — a long path or address — is broken between characters.
 */
class LineWrapper
{
    private const ENCODING = 'UTF-8';

    /**
     * The lines of the text, each no wider than the width unless one character alone is wider
     *
     * @param string $text
     * @param float $width the column's width
     * @param callable(string):float $measure the width a line is drawn at
     * @return list<string> one empty line for an empty text
     */
    public function wrap(string $text, float $width, callable $measure): array
    {
        $lines = [];
        foreach (explode("\n", $this->clean($text)) as $paragraph) {
            array_push($lines, ...$this->paragraph(trim($paragraph), $width, $measure));
        }

        return $lines;
    }

    /**
     * The text as characters only, its line breaks as "\n"
     *
     * @param string $text
     * @return string
     */
    private function clean(string $text): string
    {
        $text = mb_scrub($text, self::ENCODING);
        $text = str_replace(["\r\n", "\r", "\t"], ["\n", "\n", ' '], $text);

        return (string) preg_replace('/[\x{0000}-\x{0009}\x{000B}-\x{001F}\x{007F}-\x{009F}]/u', '', $text);
    }

    /**
     * The lines of one paragraph, words filled greedily
     *
     * @param string $paragraph
     * @param float $width
     * @param callable(string):float $measure
     * @return list<string>
     */
    private function paragraph(string $paragraph, float $width, callable $measure): array
    {
        $words = preg_split('/ +/u', $paragraph, -1, PREG_SPLIT_NO_EMPTY);
        if ($words === false || $words === []) {
            return [''];
        }
        $lines = [];
        $line = '';
        foreach ($words as $word) {
            $candidate = $line === '' ? $word : $line . ' ' . $word;
            if ($measure($candidate) <= $width) {
                $line = $candidate;
                continue;
            }
            if ($line !== '') {
                $lines[] = $line;
            }
            $pieces = $measure($word) <= $width ? [$word] : $this->pieces($word, $width, $measure);
            $line = (string) array_pop($pieces);
            array_push($lines, ...$pieces);
        }
        $lines[] = $line;

        return $lines;
    }

    /**
     * A word too wide for the column, cut between characters into pieces that fit
     *
     * @param string $word
     * @param float $width
     * @param callable(string):float $measure
     * @return non-empty-list<string>
     */
    private function pieces(string $word, float $width, callable $measure): array
    {
        $pieces = [];
        $piece = '';
        foreach (mb_str_split($word, 1, self::ENCODING) as $character) {
            if ($piece !== '' && $measure($piece . $character) > $width) {
                $pieces[] = $piece;
                $piece = '';
            }
            $piece .= $character;
        }
        $pieces[] = $piece;

        return $pieces;
    }
}
