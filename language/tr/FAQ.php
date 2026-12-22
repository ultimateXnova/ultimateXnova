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

$LNG['faq_overview'] = "FAQ";

$LNG['questions'] = [];
$LNG['questions'][1]['category'] = 'Yeni Baslayanlar Icin Ipuclari';
$LNG['questions'][1][1]['title'] = '1. Adim';
$LNG['questions'][1][1]['body'] = <<<BODY
<p>Bu bolumde oyundaki temel binalardan bahsedecegiz. Bu size oyuna nerden ve basarili bir imparatorluga ulasmak icin hangi binalardan baslayacaginiz ile ilgili ipuclari verecek. </p>
<h3>Solar Enerji Santrali:</h3>
<p>Eksiksiz, dogru ve tam kapasiteli hammade uretmek icin Solar Enerji Santralinizin sagladigi enerji, maden binalarinin sagladigi enerjiden daha fazla olmak zorunda. Eger, enerjiniz negatifte olursa, maden uretiminde enerjiye bagli bir üretim dususu gorulur</p>
<h3>Metal Madeni:</h3>
<p> Metal evrende hemen her gezegende olan 3 madenden bir tanesi. Metal neredeyse herseyin uretiminde kullanilir. O yuzden metal madeninizin diger madenlerden daha yuksek kademelerde olmasi tavsiye edilir..</p>
<h3>Kristal Madeni ve Deterium Sentezleyicisi</h3>
<p> Kristal gemiler, arastirmalar ve binalar icin hayati onem tasiyan bir madendir. The Crystal is an important resource for buildings, ships, and research. Üretim kapasitesi metale gore daha dusuktur. Oyuna devam ettikce Kristal ihtiyacinin ne kadar onemli oldugunu goreceksiniz. Kristal ihtiyaci da maliyeti de oyunla beraber artacak. Deuterium evrendeki en buyuk enerji kaynagi. Temel kullanim amaci gemi yakitlari olmakla beraber bazi arastirmalarda da deuterium ihtiyaci duyulmaktadir..</p>
BODY;
$LNG['questions'][1][2]['title'] = '2. Adim';
$LNG['questions'][1][2]['body'] = <<<BODY
<p>Imparatorlugunuzu genisletmek ve rakiplerinizle basa cikabilmek icin diger binalari da uygun bir sekilde gelistirmeniz lazim. Gerekli arastirmalari ve binalari yaptiginizda filonuzu yapmaya baslayabilirsiniz. Ayni zamanda savunma uniteleri ile de gezegeni saldirilardan korumus olursunuz. Kisaca bu binalari tanitalim:</p>
<h3>Tersane:</h3>
<p>Butun gemiler burada uretilir. Bazi gemilerin uretilmeleri icin daha gelismis tersanelere ve arastirmalara gerek duyulur. Teknolojiler menusunden hangi geminin uretilmek icin nelere ihtiyaci oldugunu bulabilirsiniz. Ayni zamanda tersane gelistikce gemilerin ve savunma unitelerinin üretim hizlari da gelisir.</p>
<h3>Bilimsel Araştırma Labaratuvari:</h3>
<p> Bilimsel arastirmalar yeni binalarin, gemilerin ve savunma unitelerinin uretilebilmesi icin gereklidir. Ayni zamanda bilimsel arastirmalar size evrendeki mucadelenizde bir takim artilar getirecektir. Gemilerinizin hizini artirmak, Savunmanizi guclendirmek, yada casusluk ve filo hareketlerinizi gelistirmek gibi. </p>

<h3>Robot Fabrikasi:</h3>
<p>R obot fabrikalari gezegenin altyapisi ve organizasyonu icin gereken vasifsiz is gucunu uretiyorlar.Kademesi arttikca diger binalarin yapim sureci de daha hizli isliyor. Her kademe bina inşa suresini belli olcude azaltiyor. </p>
BODY;
$LNG['questions'][1][3]['title'] = '3. Adim';
$LNG['questions'][1][3]['body'] = <<<BODY
<p>Bu bolumde biraz gezegen savunmasindan ve filo hareketlerinden bahsedecegiz.</p>
<h3>Galakside:</h3>
<p>Galakside gezinerek diger gezegenlere bakarak diger oyuncular hakkinda bilgi sahibi olursunuz. Ayni zamanda casus gondererek daha detayli bilgi sagibi olabilirsiniz. Gonderilen casus sayisini sol menudeki ayarlar seceneginden degistirebilirsiniz. </p>
<h3>Sending Fleets:</h3>
<p>Sahip oldugunuz gemileri sol menudeki Filolar secenegini tiklayarak gorebilirsiniz. Gemi yollamak icin oncelikle hangi gemiden kac tane gondereceginizi secmeniz gerekmektedir. Daha sonra geminin gidecegi koordinatlari ve gidis hizini seciniz. Hizinizi dusurdukce yakit tuketimi azalir. En sonunda ise, gorevi secmelisiniz. (Kolonilestirmek, nakliye, konuslanmak, saldiri ve yoket gibi)

</p>
<h3>Savunma:</h3>
<p> Gezegeninizi korumak icin mutlaka savunma uniteleri uretmelisiniz. Tabiki gemilerde oldugu gibi savunma uniteleri icin de tersanenin kurulmus olmasi gerekiyor. Gemilerinizin aksine savunma uniteleri saldirilar tarafindan yokedilse bile 70% oraninda tekrar kendini yeniler. </p>
BODY;

$LNG['questions'][2]['category'] = 'Gelismis Bilgiler';
$LNG['questions'][2][1]['title'] = 'Saldiri';
$LNG['questions'][2][1]['body'] = <<<BODY
<h3>Saldiri:</h3>
<p>Diger oyunculara saldirarak imparatorlugunuzu guclendirebilirsiniz. Ama ayni zamanda dikkatli de olmalisiniz. Bir kac cesit saldiri tipi vardir:</p>
<ul>
	<li>"Farmar"</li>
	<li>ACS</li>
	<li>Raid (or war)</li>
	<li>Intercept</li>
</ul>
<h3>Yagma:</h3>
<p> Bu etrafinizdaki oyunculari tarayarak, filosu zayif ve gezegeninde saldirmaya deger madeni olanlara saldirmaktir. Bu sekilde kayip vermeden yada cok az bir kayipla karli bi saldiri gerceklestirmis olursunuz. Ele gecirdiginiz madenler gemileriniz dondugunde imparatorlugunuza eklenir. </p>
<h3>İttifak Saldirisi:</h3>
<p>Saldirilarin Doruk Noktasi.<br> Evrende bir cok guclu rakibiniz, tek basiniza vurmanizin imkansiz oldugu rakipleriniz olabilir. Ama ittifaginiz ile beraberce saldiri duzenleyebiliriniz. Boylece kazanilmasi sizin icin imkansiz olan bir savasi kazanmis olursunuz. Dusman yokedildikten sonra kazanilan ittifakca anlasilan sekilde paylasilir. <br></p>
<h3>Filo Savasi:</h3>
<p>Bu iki filonun savasmasidir. Yenebileceginiz rakip filoya saldirdiktan sonra ortaya buyuk bir harabe (filo miktarina endeksli) ortaya cikar. Bunu geri donusumculeriniz vasitasiyla toplayabilirsiniz. Savas bittikten sonra savas raporundan savasin ayrintilarini gorebilirsiniz.
</p>
<h3>Roket Saldirilari</h3>
<p>Bir dusmaniniz var ve cok guclu savunmasi var. Gemi kaybetmek istemiyorsunuz. O zaman yapmaniz gereken roket saldirisi. Gezegeninizdeki roket silonuzu gelistirdikce gonderebileceginiz roket sayisi ve menziliniz artar. Ayrica Gezegenler arasi roketlerin yokettigi savunmalar kendilerini yenileyemez.</p>

BODY;

$LNG['questions'][2][2]['title'] = 'Korunma';
$LNG['questions'][2][2]['body'] = <<<BODY
<h3>Kendinizi Nasil Savunursunuz</h3>
<p>Buyuk bir filonuz ve savunmaniz varsa bir cok oyuncuyu korkutursunuz ama ayni zamanda bir cok oyuncunun da istahini kabartirsiniz. Yani, buyuk filo buyuk sorumluluk demek ve korumaniz gerek. Eger dikkatli olmazsaniz buyuk ugraslarla yaptiginiz filoyu bir anda kaybedebilirsiniz. Savunma uniteleri belki kendilerini 70% oraninda yeniler ama gemilerde bu olmaz!
</p>
<p>Bir baska korunma yontemi, gezegeninize yakalayici roketler yaparak gelecek roket saldirilarindan korumus olursunuz. </p>
<p> Ilave olarak, casusluk kademinizi artirdikca diger oyuncularin sizinle ilgili edinebilecegi bilgi de azalir. Filonuzu ve savunmanizi goremeyen dusmanlar risk almak istemezz. </p>
<p>En iyi savunma yolu, dusmanlarinizin gercekten nelerinizin oldgunu bilmemesidir. Boylece soz oyunda degilken veya internet erisiminiz yokken size saldirmak icin 2 kezdusunmeleri gerekcektir. </p>
<h3>Filonuzu koruma"</h3>
<p> Filonuzu korumak, oyundaki en buyuk gerekliliklerden birisidir. Ne yazik ki bir cok oyuncu bu konuda buyuk hatalar yapmakta. Sonucta kimse 24 saat oyunda kalamaz ve herkesin oyunda oldugu zaman belli degil. O yuzden oyunda olmayacaginiz sure zarfinda filonuzu korumak icin bir kac yontem var. <br>

Konuslanmaya Gondermek : Eger ayiniz yoksa filonuzu ve madenlerinizi baska bir gezegene, daha sonra tekrar online olacaginiz zaman varacak hizda konuslanmaya gonderebilirsiniz. Bu, etraftaki aylar tarafindan gorulebilir. Ama eger saldiri alacaksaniz, filoyu geri cektiginizde bu radarlardan kaybolur. <br>

Eger bir adet ayiniz varsa, gezegenden aya konuslanma gondermek yapilacak en akillica secenektir. Cunku rakip sizin gezegenden kalkan filonuzu gorebilir ama Ay’a gidecek filolari goremez. Ay’a radarla bakilamaz. <br>

Eger birden fazla ayiniz varsa en guvenli yol, Ay’dan Aya konuslanma gondermek. Boylece hic kimse filonuzu goremez. Ne kalktigi koordinata ne de varacagi koordinata radar atilabilir. <br>
</p>
BODY;

$LNG['questions'][2][3]['title'] = 'AYLAR';
$LNG['questions'][2][3]['body'] = <<<BODY
<p> Savaslardan sonra ortaya cikan harabelerin birleserek gezegende bir uydu olusturma sansi var. Tabi bunun icin en az 100,000 unitenin savasta imha olmasi lazim. Savastaki ortaya cikan harabe miktari arttikca Ay ortaya cikma sansi da artar. Harabe ne kadar buyuk olursa olsun maksimum ay sansi %20 olarak sinirlanmistir. </p>
<h3>Genel</h3>
<p>Aylarin da gezegenler gibi isimleri vardir. Ama varsayilan isim “AY” olarak belirlenmistir. Birden fazla ayiniz olabilir ama gezegen basina sadece 1 tane olur. Aylarda kuracaginiz radar istasyonlari ile dusman filolari gorebilirsiniz. Yada sicrama gecitleri yaparak bir koordinattan bir koordinata yakit tuketmeden aninda isinlanabilirsiniz. </p>
<h3>Aylarin Alanlari</h3>
<p> Ay harabeye bagli olarak olusabilir. Ayni zamanda oyun yoneticisinden izin alinip bir arkadasiniz yada ittifak uyeniz ile denenebilir. Ay cikarmak icin gereken en ideal rakam 1667 kucuk nakliyedir. Uretimleri kolay ve istedigi hammadde az ve yokedilmeleri kolaydir. 1667 kucuk nakliye size 20% lik (ki bu maksimum sans) ay olusma sansi verir. </p>

<p>Diger bir ihtimal ise savunma olarak 3334 adet roket atici yada hafif lazer yapmaktir. </p><p> Savastaki maden arttikca ayin buyuklugu de artmaktadir. Aylarin buyuklugu savas ne kadar olursa olsun maksimum 8944 kmdir.

<h3>Yapilanma</h3>
<p>Ayda yapilacak binalar gezegenlerdeki kadar cok degildir. Ay’da yapilmasi mumkun binalar : Maden depolari, Robot fabrikasi, Nanit, Tersane, İttifak Deposu, Ay Merkez Istasyonu, Radar ve Sıçrama Gecididir. Eger ayda gemi yada savunma uretmeyi dusunmuyorsaniz tersane kurmanin bir anlami yok. Ama ittifak depose cok yararli olacaktir. <br> Fakat ayda olup gezegende olmayan 3 ozel bina vardir. Bunlar: </p>
<ul><li><p><b>Ay Merkez Istasyonu</b><br> Bu bina ayda bina yapimi icin kullanilabilecek alan acar. Her kademe size kullanmak icin 3 birimlik alan verir. </p></li>
<li><p><b>Radar Istasyonu</b><br> Bu diger gezegenlerdeki filo aktivitelerini gorebilmek uzere size radar sensoru verir. Fakat radar sensoru diger aylardaki filo hareketlerini goremezler. Kademe arttikca gorebileceginiz menzil de artar. </p></li>
<li><p><b>Sıçrama Gecidi</b><br> Filolarinizi bir aydan digerine isinlamak icin kullanilir. Isinlama aninda gerceklesir ve bunun icin yakit istemez. Ama, sicrama gecidi ile aydaki madenler beraber gitmez. Bu islemin gerceklesmesi icin aydaki filonun isinlancagi diger ayda da sicrama gecidi olmasi gerekmektedir.  Her sicramadan sonra belli bir sure beklemeniz gerekir.</p></li></ul>
<p>Asagida aylar icin ideal gelisim plani verilmistir:<br>
<b>Kisaltmalar:</b><br>
MRK - Ay Merkez Istasyonu<br>
RDR - Radar Istasyonu<br>
SG - Sıçrama Gecidi<br>
RF - Robot Fabrikasi</p>
<p>MRK1 - RF1 - RF2 - MRK2 - RDR1 - RF3 - MRK3 - RDR2 - RF4 - MRK4 - RDR3 - RF5 - MRK5 - RDR4 - RF6 - MRK6 - RDR5 - RDR6 - MRK7 - RDR7 - RDR8 - MRK8 - SG1<br>
Bu siralama eger herhangi bir fikriniz yoksa tavsiye edilen siralamadir. Tabiki tecrubeli oyuncularin kendilerine gore gelistirdikleri fikirleri ve stratejileri vardir. <p>
<h3>Ay Yoketme</h3>
<p>Ay olustugu gibi yokedilebilir de. Ama her gemi ayi yokedemez. Bunun icin ozel gemiler vardir. </p>
<p>Olum Yildizi yada diger adiyla R.I.P. adli gemi ile ay yokedilebilir. Bunu icin filo menusunden bu gemiyi ve miktarini secip, vurulacak ayin koordinatlarini girdikten sonra gorevlerden “Yoket” secenegini isaretlemelisiniz. Fakat onemli bir nokta ayin yokedilme ihtimali kadar filonuzun da yok olma sansi var. !</p>
BODY;

$LNG['questions'][2][4]['title'] = 'İttifak';
$LNG['questions'][2][4]['body'] = <<<BODY
<h3>Nasil İttifak Kurulur</h3>
<p>Soldaki Menuden ittifak secenegine tikladiktan sonra “Yeni İttifak Olustur: secenegi ile ittifak kurabilirsiniz. Yapmaniz gereken İttifak ismini ve TAG (Kisaltma) girmektir. Bunu gerceklestirdikten sonra ittifaginiz kurulmus ve sizde kurucusu olacaksiniz.</p>
<p>İttifak kurulduktan sonra asagidaki bilgiler bulacaksiniz:<br>"Uyeler": Buradan ittifaktaki uyelerin sayisini gorebilirsiniz<br>"Rutbeniz": burada ittifaktaki konumunuzu goreceksiniz. Eger kurucu iseniz ittifagi yonet linkinden ittifakla ilgili duzenlemeler yapabilirsiniz.<br>"Sirkuler Mesaji": Buradan ittifak uyelerine mesaj gonderebilirsiniz.</p>
<h3>Ittifagin Yonetimi</h3>
<p>Bu menuden ittifakla ilgili bilgileri duzenleyebilirsiniz. Ittifagin tanimi,  metinler ve sayfasi gibi. Ayni zamanda uyeleri yonet menusuyle rutbeler belirleyip, uyelerin yekilerini atayabilirsiniz. Eger ilerde ittifagi devretmek isterseniz uyelerden birine Sag Kol ozelligi vermeniz gerkmektedir.
<br> Ayni zamanda ittifagi dagit menusuyle de ittifagi dagitabilirsiniz Ama ittifaktan ayril dediginizde İttifak belirlediginiz Sag Kol’a devredilir. Ayni zamanda kurucu yada kurucunun yetki verdigi uyeler bu sayfadan uye basvurularini degerlendirebilir. </p>
BODY;

// ---- translations added 2026-12 ----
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
$LNG['questions'][3][4]['body'] = '<p>Bir savaşın enkaz alanı bir ay oluşturabilir. Her 100.000 birim enkaz %1 şans ekler, en fazla %20’ye kadar.</p>';
$LNG['questions'][3][5]['title'] = 'İttifak saldırısı nedir?';
$LNG['questions'][3][5]['body'] = '<p>Birkaç oyuncu birlikte saldırır. İlk oyuncu bir saldırı başlatır ve “Birlik” üzerinden başka filoları davet eder; bunlar aynı anda varır.</p>';
$LNG['questions'][3][6]['title'] = 'Enkaz alanlarını nasıl toplarım?';
$LNG['questions'][3][6]['body'] = '<p>Geri Dönüşümcüler enkaz alanlarını toplar. Yakınındaki alanlar galakside gösterilir.</p>';
$LNG['questions'][4]['category'] = 'İttifak ve iletişim';
$LNG['questions'][4]['icon'] = 'bi-people';
$LNG['questions'][4][1]['title'] = 'Nasıl ittifak kurarım veya bir ittifaka katılırım?';
$LNG['questions'][4][1]['body'] = '<p>İttifak bölümünde etiket ve isimle kendi ittifakını kurabilir ya da mevcut ittifakları arayıp başvurabilirsin.</p>';
$LNG['questions'][4][2]['title'] = 'Sohbet nerede?';
$LNG['questions'][4][2]['body'] = '<p>Sohbeti sağ alttaki düğmeyle aç. Evrenindeki tüm oyuncular tarafından ortak kullanılır.</p>';
$LNG['questions'][4][3]['title'] = 'Mesajları nasıl takip ederim?';
$LNG['questions'][4][3]['body'] = '<p>Mesajlar casusluk, savaş ve oyuncular gibi klasörlere ayrılır. Okunmamış olanlar üst çubukta sayılır ve birkaçını aynı anda silebilirsin.</p>';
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
