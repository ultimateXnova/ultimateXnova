<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

// Turkce'ye Ibrahim Senyer tarafindan cevirilmistir. Butun Haklari saklidir (C) 2013
// Copyright (C) 2010-2012 Slaver
// Translated into Turkish by Ibraihm Senyer . All rights reversed (C) 2013
// Copyright (C) 2010-2012 Slaver

$LNG['faq_overview'] = 'FAQ';

$LNG['questions'] = [];
$LNG['questions'][1]['category'] = 'İlk adımlar';
$LNG['questions'][1][1]['title'] = 'Nereden başlamalıyım?';
$LNG['questions'][1][1]['body'] = '<p>Önce güneş enerjisi santralini, metal ve kristal madenini, ardından deuterium sentezleyicisini inşa et. Kaynak çubuğunda enerjiyi yeşilde tut: kırmızıysa madenler daha az üretir.</p>';
$LNG['questions'][1][2]['title'] = 'Madenlerim neden üretmiyor?';
$LNG['questions'][1][2]['body'] = '<p>Çoğu zaman enerji eksiktir veya depo doludur. İkisini de kaynak çubuğundan kontrol et. Binalar sayfasındaki kaynaklar sekmesinde her madenin yüzdesini ayarlarsın.</p>';
$LNG['questions'][1][3]['title'] = 'İnşaat kuyruğu nasıl çalışır?';
$LNG['questions'][1][3]['body'] = '<p>Birden fazla işi arka arkaya sıraya koyabilirsin. Süren inşaat ilerlemeyi, kalan süreyi ve bitiş saatini gösterir. İptal edersen kaynakları geri alırsın.</p>';
$LNG['questions'][2]['category'] = 'Ekonomi ve gelişim';
$LNG['questions'][2][1]['title'] = 'Depolar ne işe yarar?';
$LNG['questions'][2][1]['body'] = '<p>Depolar bir gezegenin ne kadar metal, kristal ve deuterium tutabileceğini belirler. Depo doluysa o kaynağın üretimi durur.</p>';
$LNG['questions'][2][2]['title'] = 'İnşaat süreleri nasıl kısalır?';
$LNG['questions'][2][2]['body'] = '<p>Robot fabrikası ve daha sonra nanit fabrikası bina ve tersane sürelerini kısaltır. Araştırmalarda laboratuvar önemlidir.</p>';
$LNG['questions'][2][3]['title'] = 'Karanlık madde nedir?';
$LNG['questions'][2][3]['body'] = '<p>Karanlık madde özel bir para birimidir.</p>{dm}';
$LNG['questions'][2][4]['title'] = 'Diğer gezegenlerden nasıl kaynak getiririm?';
$LNG['questions'][2][4]['body'] = '<p>Savunma ve hammadde sayfalarında: “Hammaddeleri güvene al” diğer gezegenlerindeki hammaddeleri hemen bulunduğun gezegene getirir. Hangi gezegenler ve hangi hammaddeler olacağını sen seçersin.</p>';

$LNG['questions'][1]['icon'] = 'bi-rocket-takeoff';
$LNG['questions'][1][4]['title'] = '3D görünümü nasıl kullanırım?';
$LNG['questions'][1][4]['body'] = '<p>Panelini açmak için bir binaya, gemiye veya savunmaya tıkla. Döndürmek için sürükle, yakınlaştırmak için kaydır, sıfırlamak için çift tıkla. 3D arka plan ayarlardan belirlenir.</p>';
$LNG['questions'][2]['icon'] = 'bi-graph-up-arrow';
$LNG['questions'][2][5]['title'] = 'Tüm gezegenleri aynı anda nerede görebilirim?';
$LNG['questions'][2][5]['body'] = '<p>İmparatorluk, tüm gezegenlerin üretimini, binalarını, araştırmalarını, gemilerini ve savunmasını tek bir genel bakışta gösterir.</p>';
$LNG['questions'][3]['category'] = 'Filo ve savaş';
$LNG['questions'][3]['icon'] = 'bi-bullseye';
$LNG['questions'][3][1]['title'] = 'Nasıl filo gönderirim?';
$LNG['questions'][3][1]['body'] = '<p>Filo menüsünü kullan ya da doğrudan galaksiden gönder. Gemileri, hedefi, görevi ve hızı seç; uçuş süresi ve yakıt önceden gösterilir.</p>';
$LNG['questions'][3][2]['title'] = '“Kaçırma” ne demek?';
$LNG['questions'][3][2]['body'] = '<p>Kaçırma, çevrimdışıyken filonu ve hammaddelerini erişilemez bir yere taşımak demektir; örneğin daha sonra geri çağırdığın bir konuşlanma uçuşuyla. Uçuştaki bir filo gezegende saldırıya uğrayamaz.</p>';
$LNG['questions'][3][3]['title'] = 'Savaşta savunmama ne olur?';
$LNG['questions'][3][3]['body'] = '<p>Yok edilen savunmanın bir kısmı savaştan sonra kendini yeniden inşa eder. Gezegenler arası roketler savunmayı kalıcı olarak yok eder; yakalayıcı roketler bunlara karşı korur.</p>';
$LNG['questions'][3][4]['title'] = 'Ay nasıl oluşur?';
$LNG['questions'][3][4]['body'] = '<p>Bir savaşın enkaz alanı bir ay oluşturabilir. Her {debris} birim enkaz %1 şans ekler, en fazla %{moon}.</p>';
$LNG['questions'][3][5]['title'] = 'İttifak saldırısı nedir?';
$LNG['questions'][3][5]['body'] = '<p>Birkaç oyuncu birlikte saldırır. İlk oyuncu bir saldırı başlatır ve “Birlik” üzerinden başka filoları davet eder; bunlar aynı anda varır.</p>';
$LNG['questions'][3][6]['title'] = 'Enkaz alanlarını nasıl toplarım?';
$LNG['questions'][3][6]['body'] = '<p>Geri Dönüşümcüler enkaz alanlarını toplar. Yakınındaki alanlar galakside gösterilir.</p>';
$LNG['questions'][4]['category'] = 'İttifak ve iletişim';
$LNG['questions'][4]['icon'] = 'bi-people';
$LNG['questions'][4][1]['title'] = 'Nasıl ittifak kurarım veya bir ittifaka katılırım?';
$LNG['questions'][4][1]['body'] = '<p>İttifak bölümünde etiket ve isimle kendi ittifakını kurabilir ya da mevcut ittifakları arayıp başvurabilirsin.</p>';
$LNG['questions'][4][2]['title'] = 'Sohbet nerede?';
$LNG['questions'][4][2]['body'] = '<p>Sohbeti sağ alttaki düğmeyle aç. Evrenindeki tüm oyuncular tarafından ortak kullanılır.</p><p>Bir mesajdaki “Çevir” düğmesi onu senin diline çevirir. Bu, Chrome ve Edge’de çalışır ve ilk seferinde biraz sürer.</p>';
$LNG['questions'][4][3]['title'] = 'Mesajları nasıl takip ederim?';
$LNG['questions'][4][3]['body'] = '<p>Raporlar ve bildirimler komuta merkezine gelir ve türe göre sıralanır. Yukarıdaki zil yenilikleri sayar.</p><p>Galaksideki yıldız bir gezegeni favorilere ekler. Favoriler komuta merkezinin hızlı gönderim bölümünde ve filo sayfasında görünür.</p>';
$LNG['questions'][4][4]['title'] = 'Botlar nedir?';
$LNG['questions'][4][4]['body'] = '<p>Botlar bilgisayar kontrolündeki oyunculardır. Normal oyuncular gibi inşa eder, araştırır ve uçar; evreni canlı tutarlar.</p>';
$LNG['questions'][5]['category'] = 'Hesap ve güvenlik';
$LNG['questions'][5]['icon'] = 'bi-shield-lock';
$LNG['questions'][5][1]['title'] = 'Nasıl giriş yaparım?';
$LNG['questions'][5][1]['body'] = '<p>Kullanıcı adın veya e-posta adresin ve şifrenle. Tek bir hesap her evrende geçerlidir; sol üstten geçiş yapabilirsin.</p>';
$LNG['questions'][5][2]['title'] = 'Şifremi unuttum.';
$LNG['questions'][5][2]['body'] = '<p>Başlangıç sayfasındaki “Şifremi unuttum” sana yeni bir şifre belirlemen için e-postayla bir bağlantı gönderir.</p>';
$LNG['questions'][5][3]['title'] = 'Hesabımı daha fazla nasıl koruyabilirim?';
$LNG['questions'][5][3]['body'] = '<p>Ayarlardan iki aşamalı girişi aç. Böylece giriş yaparken e-postayla ek bir kod alırsın.</p>';
$LNG['questions'][5][4]['title'] = 'Tatil modu nedir?';
$LNG['questions'][5][4]['body'] = '<p>Tatil modunda kimse sana saldıramaz, ancak üretim ve inşaat durur. Ayarlardan açabilirsin.</p>';
$LNG['questions'][5][5]['title'] = 'Birden fazla hesabım olabilir mi?';
$LNG['questions'][5][5]['body'] = '<p>Hayır, kişi başına bir hesap. Ayrıntılar kurallarda yer alıyor.</p>';
$LNG['questions'][5][6]['title'] = 'Bir hata buldum.';
$LNG['questions'][5][6]['body'] = '<p>Hata sayfaları bir hata kodu gösterir ve bunu otomatik olarak ekibe bildirir. Ayrıca Yardım ve Destek bölümünden bir destek talebi de yazabilirsin.</p>';
$LNG['questions'][5][7]['title'] = 'Konuk olarak oynuyorum. Oyunumu nasıl güvenceye alırım?';
$LNG['questions'][5][7]['body'] = '<p>Ayarlardaki “Şimdi güvenceye al” ile e-posta ve parola belirler ya da bir hizmet bağlarsın. Bunu yapmazsan çıkış yaptığında veya 31 gün oynamadığında oyunun kaybolur.</p>';
$LNG['questions'][5][8]['title'] = 'İlk adımlar ne işe yarar?';
$LNG['questions'][5][8]['body'] = '<p>Üstteki çubuk bir sonraki hedefini gösterir. Hedefe ulaştığında ödülünü oradan al. Ödül bir sonraki hedef için yeterlidir. Ayrıca her binanın ve her araştırmanın ilk seviyeleri daha çabuk biter.</p>';
