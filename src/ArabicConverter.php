<?php

namespace Drupal\arabic_converter;

/**
 * Service for converting Latin text to Arabic script.
 *
 * This service provides a method to transliterate a string from Latin characters
 * into Arabic script based on a set of transliteration rules.
 */
class ArabicConverter {

  /**
   * Transliterates a Latin string into Arabic script.
   *
   * @param string $latinString
   *   The input string in Latin characters, following the module's rules.
   *
   * @return string
   *   The transliterated string in Arabic script.
   */
  public function transliterate(string $latinString): string {
    $translitMap = [
      // Multi-character transliterations (longest first for strtr to work correctly).
      'kh' => 'خ',
      'KH' => 'خ',
      'gh' => 'غ',
      'GH' => 'غ',
      'sh' => 'ص',
      'SH' => 'ص',
      'th' => 'ث',
      'dh' => 'ذ',
      'aw' => 'او',
      'ay' => 'اي',

      // Long vowels with diacritics (from README).
      'ā' => 'ا',
      'ī' => 'ي',
      'ū' => 'و',

      // Emphatic consonants (uppercase).
      'S' => 'س',
      'D' => 'د',
      'T' => 'ت',
      'Z' => 'ز',
      'H' => 'ه',

      // Single-character lowercase vowels and consonants.
      // Order matters for strtr: 'a' should be after 'ā' if both are present.
      'a' => 'ا', 'A' => 'ا',
      'i' => 'ي', 'I' => 'ي',
      'u' => 'و', 'U' => 'و',
      'e' => 'ي', 'E' => 'ي', // Assuming 'e' maps to 'ي' (like 'i')
      'o' => 'و', 'O' => 'و', // Assuming 'o' maps to 'و' (like 'u')
      'b' => 'ب', 'B' => 'ب',
      't' => 'ت', 'T' => 'ت',
      'j' => 'ج', 'J' => 'ج',
      'd' => 'د', 'D' => 'د', // D is emphatic
      'r' => 'ر', 'R' => 'ر',
      'z' => 'ز', 'Z' => 'ز', // Z is emphatic
      's' => 'س', 'S' => 'س', // S is emphatic
      'f' => 'ف', 'F' => 'ف',
      'q' => 'ق', 'Q' => 'ق',
      'k' => 'ك', 'K' => 'ك',
      'l' => 'ل', 'L' => 'ل',
      'm' => 'م', 'M' => 'م',
      'n' => 'ن', 'N' => 'ن',
      'h' => 'ه', 'H' => 'ه', // H is emphatic
      'w' => 'و', 'W' => 'و',
      'y' => 'ي', 'Y' => 'ي',

      // Special characters.
      '\'' => 'ء', // Hamzah
      '`' => 'ع',  // 'Ayn
    ];

    $solarChars = ['t', 'th', 'd', 'dh', 'r', 'z', 's', 'sh', 'S', 'D', 'T', 'Z', 'l', 'n'];

    // Keep original words for contextual checks (e.g., for Taa Marbuta).
    $originalWords = explode(' ', $latinString);

    // Handle shaddah (doubled consonants) by inserting a shaddah mark.
    $latinString = preg_replace_callback('/([b-df-hj-np-tv-z])\1/i', function ($matches) {
      return $matches[1] . 'ّ';
    }, $latinString);

    $words = explode(' ', $latinString);
    $processedWords = [];

    foreach ($words as $word) {
      if (str_starts_with(strtolower($word), 'al-')) {
        $rest = substr($word, 3);
        $isSolar = FALSE;

        $firstTwo = strtolower(substr($rest, 0, 2));
        $firstOne = strtolower(substr($rest, 0, 1));

        if (in_array($firstTwo, $solarChars)) {
          $isSolar = TRUE;
        }
        elseif (in_array($firstOne, $solarChars)) {
          $isSolar = TRUE;
        }

        $restArabic = strtr($rest, $translitMap);

        if ($isSolar) {
          $processedWords[] = 'ال' . 'ّ' . $restArabic;
        }
        else {
          $processedWords[] = 'ال' . $restArabic;
        }
      }
      else {
        $processedWords[] = strtr($word, $translitMap);
      }
    }

    $arabicString = implode(' ', $processedWords);

    // Post-processing for contextual rules.
    $finalWords = [];
    $arabicWords = explode(' ', $arabicString);
    foreach ($originalWords as $i => $latinWord) {
      if (isset($arabicWords[$i])) {
        // Rule for Taa Marbuta: 'ah' at the end of a word becomes 'ة'.
        if (str_ends_with(strtolower($latinWord), 'ah')) {
          // Replace final 'ه' with 'ة'.
          $finalWords[] = preg_replace('/ه$/u', 'ة', $arabicWords[$i]);
        }
        else {
          $finalWords[] = $arabicWords[$i];
        }
      }
    }

    return $this->shapeScript(implode(' ', $finalWords));
  }

  /**
   * Helper function to perform core transliteration and contextual shaping.
   *
   * @param string $isolatedString
   *   The isolated Arabic string to shape.
   *
   * @return string
   *   The shaped Arabic string.
   */
  private function shapeScript(string $isolatedString): string {
    // Unicode Presentation Forms-B for Arabic characters.
    $charForms = [
      'ا' => ['&#xFE8D;', '&#xFE8E;', '&#xFE8D;', '&#xFE8E;'], 'ب' => ['&#xFE8F;', '&#xFE90;', '&#xFE91;', '&#xFE92;'],
      'ت' => ['&#xFE95;', '&#xFE96;', '&#xFE97;', '&#xFE98;'], 'ث' => ['&#xFE99;', '&#xFE9A;', '&#xFE9B;', '&#xFE9C;'],
      'ج' => ['&#xFE9D;', '&#xFE9E;', '&#xFE9F;', '&#xFEA0;'], 'ح' => ['&#xFEA1;', '&#xFEA2;', '&#xFEA3;', '&#xFEA4;'],
      'خ' => ['&#xFEA5;', '&#xFEA6;', '&#xFEA7;', '&#xFEA8;'], 'د' => ['&#xFEA9;', '&#xFEAA;', '&#xFEA9;', '&#xFEAA;'],
      'ذ' => ['&#xFEAB;', '&#xFEAC;', '&#xFEAB;', '&#xFEAC;'], 'r' => ['&#xFEAD;', '&#xFEAE;', '&#xFEAD;', '&#xFEAE;'],
      'z' => ['&#xFEAF;', '&#xFEB0;', '&#xFEAF;', '&#xFEB0;'], 's' => ['&#xFEB1;', '&#xFEB2;', '&#xFEB3;', '&#xFEB4;'],
      'ش' => ['&#xFEB5;', '&#xFEB6;', '&#xFEB7;', '&#xFEB8;'], 'ص' => ['&#xFEB9;', '&#xFEBA;', '&#xFEBB;', '&#xFEBC;'],
      'ض' => ['&#xFEBD;', '&#xFEBE;', '&#xFEBF;', '&#xFEC0;'], 'ط' => ['&#xFEC1;', '&#xFEC2;', '&#xFEC3;', '&#xFEC4;'],
      'ظ' => ['&#xFEC5;', '&#xFEC6;', '&#xFEC7;', '&#xFEC8;'], 'ع' => ['&#xFEC9;', '&#xFECA;', '&#xFECB;', '&#xFECC;'],
      'غ' => ['&#xFECD;', '&#xFECE;', '&#xFECF;', '&#xFED0;'], 'ف' => ['&#xFED1;', '&#xFED2;', '&#xFED3;', '&#xFED4;'],
      'ق' => ['&#xFED5;', '&#xFED6;', '&#xFED7;', '&#xFED8;'], 'ك' => ['&#xFED9;', '&#xFEDA;', '&#xFEDB;', '&#xFEDC;'],
      'ل' => ['&#xFEDD;', '&#xFEDE;', '&#xFEDF;', '&#xFEE0;'], 'م' => ['&#xFEE1;', '&#xFEE2;', '&#xFEE3;', '&#xFEE4;'],
      'ن' => ['&#xFEE5;', '&#xFEE6;', '&#xFEE7;', '&#xFEE8;'], 'ه' => ['&#xFEE9;', '&#xFEEA;', '&#xFEEB;', '&#xFEEC;'],
      'و' => ['&#xFEED;', '&#xFEEE;', '&#xFEED;', '&#xFEEE;'], 'ي' => ['&#xFEF1;', '&#xFEF2;', '&#xFEF3;', '&#xFEF4;'],
      'ء' => ['&#xFE80;', '&#xFE80;', '&#xFE80;', '&#xFE80;'], 'ة' => ['&#xFE93;', '&#xFE94;', '&#xFE93;', '&#xFE94;'],
    ];
    $nonConnecting = ['ا', 'د', 'ذ', 'ر', 'ز', 'و', 'ء', 'ة'];
    $shaddahChar = 'ّ';
    $shaddahHtml = '&#x0651;';

    $words = explode(' ', $isolatedString);
    $shapedWords = [];
    foreach ($words as $word) {
      $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
      $wordLen = count($chars);
      $shapedWord = '';
      for ($i = 0; $i < $wordLen; $i++) {
        $char = $chars[$i];
        if ($char === $shaddahChar) {
          $shapedWord .= $shaddahHtml;
          continue;
        }
        if (!isset($charForms[$char])) {
          $shapedWord .= $char;
          continue;
        }
        $prevCharConnects = ($i > 0) && !in_array($chars[$i - 1], $nonConnecting, TRUE) && $chars[$i - 1] !== $shaddahChar;
        $hasNextChar = ($i < $wordLen - 1) && ($chars[$i + 1] !== $shaddahChar);
        $formIdx = ($prevCharConnects << 1) | $hasNextChar;
        $shapedWord .= $charForms[$char][$formIdx];
      }
      $shapedWords[] = $shapedWord;
    }
    $shapedString = implode(' ', $shapedWords);

    $laaLigatures = [
      $charForms['ل'][2] . $charForms['ا'][1] => '&#xFEFB;',
      $charForms['ل'][3] . $charForms['ا'][1] => '&#xFEFB;',
      $charForms['ل'][0] . $charForms['ا'][0] => '&#xFEFC;',
    ];
    $shapedString = strtr($shapedString, $laaLigatures);

    return html_entity_decode($shapedString, ENT_QUOTES, 'UTF-8');
  }

}
