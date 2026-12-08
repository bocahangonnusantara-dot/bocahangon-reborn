<?php
namespace App\Services\Akta;

/** Layout only. Receives explicit redaction blocks, never invents legal text. */
final class UniversalAktaWordFormatter
{
    public function plan(array $blocks): array
    {
        if (!$blocks || !array_is_list($blocks)) throw new \InvalidArgumentException('Empty or invalid blocks');
        foreach ($blocks as $b) {
            if (!is_array($b) || !in_array($b['role'] ?? null, ['title','heading','article_title','article_number','number','paragraph','signature','blank'], true)
                || !is_string($b['text'] ?? null) || !preg_match('//u', $b['text'])
                || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', $b['text'])
                || ($b['role'] !== 'blank' && trim($b['text']) === '')
                || ($b['role'] === 'blank' && $b['text'] !== '')) throw new \InvalidArgumentException('Invalid redaction block');
        }
        return $blocks;
    }
    public function write(array $blocks, string $path): void
    {
        $blocks = $this->plan($blocks);
        if (file_exists($path) || is_link($path) || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'docx') throw new \InvalidArgumentException('New DOCX path required');
        $word = new \PhpOffice\PhpWord\PhpWord();
        $word->setDefaultFontName('Courier New');
        $word->setDefaultFontSize(12);
        $section = $word->addSection(['paperSize'=>'A4','orientation'=>'portrait','marginLeft'=>3402,'marginRight'=>567,'marginTop'=>1020,'marginBottom'=>1247,'footerHeight'=>567]);
        $section->addText('DRAFT - BELUM UNTUK PENANDATANGANAN',['bold'=>true],['alignment'=>'center']);
        foreach ($blocks as $b) {
            $center = in_array($b['role'], ['title','heading','article_title','article_number','number','signature'], true);
            $bold = $center && $b['role'] !== 'signature';
            $section->addText($b['text'] === '' ? ' ' : $b['text'], ['name'=>'Courier New','size'=>12,'bold'=>$bold], ['alignment'=>$center?'center':'both','spaceBefore'=>0,'spaceAfter'=>0,'spacing'=>480,'spacingLineRule'=>'exact','keepNext'=>$bold]);
        }
        $handle = fopen($path,'x');
        if ($handle === false) throw new \RuntimeException('Cannot reserve output');
        fclose($handle);
        $previous = \PhpOffice\PhpWord\Settings::isOutputEscapingEnabled();
        \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);
        try { \PhpOffice\PhpWord\IOFactory::createWriter($word,'Word2007')->save($path); }
        catch (\Throwable $e) { @unlink($path); throw $e; }
        finally { \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled($previous); }
    }
}