# Volcanus_SynchronizerToken

[![Latest Stable Version](https://poser.pugx.org/volcanus/synchronizer-token/v/stable.png)](https://packagist.org/packages/volcanus/synchronizer-token)
[![Continuous Integration](https://github.com/k-holy/volcanus-synchronizer-token/actions/workflows/ci.yml/badge.svg)](https://github.com/k-holy/volcanus-synchronizer-token/actions/workflows/ci.yml)

CSRF対策や二重送信防止のための、シンクロナイザートークンを生成・検証するPHPクラスライブラリです。
トークンはセッション（PHP標準のセッション、または Symfony HttpFoundation のセッション）に保存されます。

## 対応環境

* PHP 8.3以降（8.3 / 8.4 / 8.5 で動作確認）
* Symfony HttpFoundation のセッションを利用する場合は symfony/http-foundation 6.4 / 7.4

## トークンの再利用について

既定では、`check()` で検証に成功したトークンも有効期限（`lifetime`、既定 1800 秒）内であれば再利用できます。
二重送信を防ぐなど、トークンを一度だけ有効にしたい場合は `consume` オプションを有効にしてください（3.2.0 以降）。

```php
$processor = new \Volcanus\SynchronizerToken\TokenProcessor($storage, [
    'consume' => true, // 検証に成功したトークンを破棄する
]);
```

