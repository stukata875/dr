<?php
$page_title = 'Политика за поверителност - Сиела Норма АД';
include 'header.php';
?>

<style>
/* ============================================
   ПОЛИТИКА ЗА ПОВЕРИТЕЛНОСТ - ОПРОСТЕНА ВЕРСИЯ
   ============================================ */

.privacy-page {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 20px;
    font-family: 'Segoe UI', Arial, sans-serif;
    line-height: 1.6;
    color: #333;
}

.privacy-content {
    background: white;
    padding: 50px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.05);
    border: 1px solid #eaeaea;
}

.privacy-page h1 {
    text-align: center;
    color: #e60000;
    margin-bottom: 15px;
    font-size: 2.5rem;
    font-weight: 600;
}

.privacy-page h2 {
    color: #222;
    margin: 40px 0 20px 0;
    font-size: 1.8rem;
    padding-bottom: 10px;
    border-bottom: 2px solid #e60000;
}

.privacy-page h3 {
    color: #444;
    margin: 25px 0 15px 0;
    font-size: 1.4rem;
}

.privacy-page h4 {
    color: #555;
    margin: 20px 0 10px 0;
    font-size: 1.2rem;
}

.privacy-page p {
    margin-bottom: 15px;
    color: #555;
}

.privacy-page .company-header {
    text-align: center;
    margin: 30px 0 40px;
    padding: 25px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    border-left: 5px solid #e60000;
}

.privacy-page .company-header h2 {
    margin: 0 0 10px 0;
    border-bottom: none;
    color: #e60000;
    font-size: 2rem;
}

.privacy-page .company-header p {
    margin: 0;
    font-size: 1.1rem;
    color: #666;
}

.privacy-page .intro-box {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 10px;
    margin: 30px 0;
    border-left: 4px solid #e60000;
}

.privacy-page .intro-box p {
    margin: 0 0 15px 0;
    font-size: 1.05rem;
}

.privacy-page .intro-box p:last-child {
    margin-bottom: 0;
}

.privacy-list {
    background: #fafafa;
    padding: 25px;
    border-radius: 8px;
    margin: 15px 0 25px;
    border: 1px solid #eee;
}

.privacy-list ul, .privacy-list ol {
    margin: 0;
    padding-left: 25px;
}

.privacy-list li {
    margin-bottom: 10px;
    color: #555;
}

.privacy-list li strong {
    color: #333;
    font-weight: 600;
}

.privacy-table {
    width: 100%;
    border-collapse: collapse;
    margin: 25px 0;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border: 1px solid #e0e0e0;
}

.privacy-table th {
    background: #e60000;
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
}

.privacy-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    color: #555;
    vertical-align: top;
}

.privacy-table tr:last-child td {
    border-bottom: none;
}

.privacy-table tr:hover td {
    background: #fff5f5;
}

.privacy-table .cookie-name {
    font-weight: 600;
    color: #e60000;
    font-family: monospace;
}

.tag {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    text-align: center;
}

.tag-contract {
    background: #2c3e50;
    color: white;
}

.tag-consent {
    background: #8e44ad;
    color: white;
}

.tag-interest {
    background: #e67e22;
    color: white;
}

.tag-legal {
    background: #27ae60;
    color: white;
}

.info-box {
    background: #f0f7ff;
    border: 1px solid #cce5ff;
    border-left: 4px solid #e60000;
    border-radius: 6px;
    padding: 20px 25px;
    margin: 25px 0;
}

.info-box p {
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.info-box i {
    color: #e60000;
    font-size: 1.3rem;
}

.note-box {
    background: #fff9e6;
    border: 1px solid #ffeeba;
    border-left: 4px solid #ffc107;
    padding: 15px 20px;
    border-radius: 6px;
    margin: 20px 0;
}

.highlight {
    background: #f0f0f0;
    padding: 2px 5px;
    border-radius: 4px;
    font-weight: 500;
    color: #e60000;
}

.cookie-categories {
    margin: 30px 0;
}

.cookie-category {
    margin-bottom: 30px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
}

.cookie-category h4 {
    margin: 0;
    padding: 15px 20px;
    background: #f5f5f5;
    color: #333;
    font-size: 1.2rem;
    border-bottom: 2px solid #e60000;
}

.cookie-category table {
    width: 100%;
    border-collapse: collapse;
}

.cookie-category td {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
}

.cookie-category td:first-child {
    font-weight: 600;
    color: #e60000;
    width: 30%;
}

.cookie-category tr:last-child td {
    border-bottom: none;
}

.contact-box {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 40px;
    border-radius: 10px;
    margin: 40px 0 20px;
}

.contact-box h3 {
    color: white;
    margin: 0 0 20px 0;
    font-size: 1.8rem;
    border-bottom: 2px solid rgba(255,255,255,0.2);
    padding-bottom: 15px;
}

.contact-box p {
    margin: 15px 0;
    display: flex;
    align-items: center;
    gap: 15px;
    color: #ecf0f1;
}

.contact-box i {
    color: #e60000;
    width: 25px;
    font-size: 1.2rem;
}

.last-updated {
    text-align:center;
    margin: 30px 0 0;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 6px;
    font-style: italic;
    color: #666;
    border-left: 4px solid #e60000;
}

/* Бутони */
.privacy-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 40px 0 20px;
    flex-wrap: wrap;
}

.privacy-btn {
    padding: 12px 30px;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}

/* БУТОН ПРИЕМАМ - ЧЕРВЕН */
.privacy-btn-primary {
    background: #e60000;
    color: white;
    border: 2px solid #e60000;
}

/* Промяна при hover - само изместване надолу, без промяна на цвета */
.privacy-btn-primary:hover {
    background: #e60000;  /* Същият червен */
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(230, 0, 0, 0.3);
    border-color: #e60000;  /* Същият червен */
}

/* БУТОН СВЪРЖЕТЕ СЕ С НАС - БЯЛ С ЧЕРВЕНА РАМКА */
.privacy-btn-secondary {
    background: white;
    color: #333;
    border: 2px solid #e60000;
}

/* Промяна при hover - само изместване надолу, без промяна на цвета */
.privacy-btn-secondary:hover {
    background: white;  /* Същият бял */
    color: #333;        /* Същият тъмен текст */
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    border-color: #e60000;  /* Същият червен */
}

/* БУТОН НАЧАЛО - СИВ */
.privacy-btn-secondary[style*="border-color: #6c757d"] {
    border-color: #6c757d;
    color: #6c757d;
    background: white;
}

/* Промяна при hover - само изместване надолу, без промяна на цвета */
.privacy-btn-secondary[style*="border-color: #6c757d"]:hover {
    background: white;        /* Същият бял */
    color: #6c757d;           /* Същият сив */
    border-color: #6c757d;     /* Същият сив */
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
}

/* Адаптивност */
@media (max-width: 768px) {
    .privacy-content {
        padding: 25px;
    }
    
    .privacy-page h1 {
        font-size: 2rem;
    }
    
    .privacy-page h2 {
        font-size: 1.5rem;
    }
    
    .privacy-page h3 {
        font-size: 1.2rem;
    }
    
    .privacy-table {
        font-size: 0.9rem;
    }
    
    .privacy-table th,
    .privacy-table td {
        padding: 10px;
    }
    
    .contact-box {
        padding: 25px;
    }
    
    .contact-box p {
        flex-direction: column;
        text-align: center;
        gap: 8px;
    }
    
    .privacy-actions {
        flex-direction: column;
    }
    
    .privacy-btn {
        width: 100%;
        justify-content: center;
    }
    
    .cookie-category td:first-child {
        width: 100%;
        display: block;
        border-bottom: none;
        padding-bottom: 5px;
    }
    
    .cookie-category td {
        display: block;
        width: 100%;
    }
}

@media (max-width: 480px) {
    .privacy-content {
        padding: 20px;
    }
    
    .privacy-page h1 {
        font-size: 1.8rem;
    }
    
    .company-header h2 {
        font-size: 1.6rem;
    }
    
    .info-box p {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<div class="privacy-page">
    <div class="privacy-content">
        <h1>ПОЛИТИКА ЗА ПОВЕРИТЕЛНОСТ НА ДАННИТЕ</h1>
        
        <div class="company-header">
            <h2>"Bookstore" АД</h2>
            <p>ЕИК 130199580, със седалище и адрес на управление: гр. София, п. к. 1510, бул. „Владимир Вазов“ № 9</p>
        </div>
        
        <div class="intro-box">
            <p><strong>ВЪВЕДЕНИЕ</strong></p>
            <p>Настоящата политика за поверителност е надлежно утвърдена от "Bookstore" АД и е в сила от 25 май 2018 г. Моля, имайте предвид, че политиката за поверителност редовно ще бъде актуализирана, за да отразява промените в начина, по който обработваме Вашите лични данни, и всички промени в приложимите закони.</p>
            <p>Настоящата политика за поверителност Ви разкрива всичко, което трябва да знаете за това как "Bookstore" АД, в ролята на администратор, защитава личните данни, които обработва във връзка с Вас като субект на лични данни и какви права имате във връзка с обработката на личните Ви данни.</p>
        </div>
        
        <h2>1. КАК ОБРАБОТВАМЕ ВАШИТЕ ЛИЧНИ ДАННИ?</h2>
        <p>Bookstore придава голямо значение на правото Ви на личен живот и защита на неприкосновеността на Вашите лични данни. Искаме да се чувствате сигурни, че когато комуникирате със "Bookstore" АД, Вашите лични данни са в добри ръце.</p>
        
        <h3>1.1. Какви категории лични данни събираме?</h3>
        <p>Като администратор на лични данни в дейността си събираме лични данни на клиенти, доставчици, бизнес партньори, експерти, потребители на уебсайтове, посетители в офисите и търговските ни обекти, участници в организирани от нас събития и др.</p>
        
        <div class="privacy-list">
            <ul>
                <li><strong>обикновени лични данни</strong> – име и фамилия, имейл адрес, телефон, адрес на доставка, позиция/работодател, банкова карта, дата на раждане, образование/професионално развитие и др.;</li>
                <li><strong>аудиовизуални материали</strong> – фотографии и изображения/кадри, заснети на видеонаблюдение чрез CCTV или други видеосистеми, и записи на глас;</li>
                <li><strong>данни за достъп до системи и приложения</strong> – системен идентификатор, LAN ID, имейл акаунт, акаунт за незабавни съобщения, системни пароли, дневници за дейността и др.;</li>
            </ul>
        </div>
        
        <p>Посочените категории лични данни са получени или пряко от Вас, или непряко от определени трети страни (напр. чрез технологията на уебсайта, от наши партньори).</p>
        
        <div class="note-box">
            <p><i class="fas fa-info-circle" style="color: #e60000;"></i> <strong>Вие ни предоставяте личните си данни доброволно</strong> и няма да бъдете подложени на неблагоприятни последици, ако не желаете да ни предоставите своите лични данни. Имайте предвид обаче, че ако не предоставите определена информация, може да не успеем да постигнем някои или всички цели, посочени в настоящата политика.</p>
        </div>
        
        <h3>1.2. За какви цели и на кое правно основание използваме Вашите лични данни?</h3>
        <p>Bookstore използва Вашите лични данни само когато това се изисква за конкретни цели:</p>
        
        <div class="privacy-list">
            <ul>
                <li><strong>Предоставяне на нашите продукти и услуги</strong> и управление на бизнес операциите;</li>
                <li><strong>Улесняване на комуникацията с Вас;</strong></li>
                <li><strong>Финансово-счетоводна дейност;</strong></li>
                <li><strong>Спазване на законовите изисквания;</strong></li>
                <li><strong>Осигуряване на непрекъсваемост на бизнеса,</strong> защита на здравето и безопасността;</li>
                <li><strong>Операции и управление на ИТ и комуникационни системи;</strong></li>
                <li><strong>Прилагане на аналитични данни</strong> към бизнес операции.</li>
            </ul>
        </div>
        
        <p>Bookstore обработва лични данни на следните правни основания:</p>
        <div class="privacy-list">
            <ul>
                <li><span class="highlight">Вашето свободно дадено съгласие;</span></li>
                <li><span class="highlight">изпълнение на договор,</span> по който Вие сте страна;</li>
                <li><span class="highlight">спазване на законово задължение</span> на Bookstore;</li>
                <li><span class="highlight">нашите легитимни интереси.</span></li>
            </ul>
        </div>
        
        <h3>1.3. На кого ще предоставяме Вашите лични данни?</h3>
        <p>Ние можем да прехвърляме лични данни на следните лица, съобразно посочените цели на обработване:</p>
        
        <div class="privacy-list">
            <ul>
                <li><strong>Професионални съветници</strong> – счетоводители, одитори, адвокати, застрахователи, банкери;</li>
                <li><strong>Доставчици на Сиела Норма</strong> – лица, които предоставят продукти и услуги;</li>
                <li><strong>Публични органи</strong> – регулаторни органи, правоприлагащи органи, съдебни органи;</li>
                <li><strong>Корпоративна/търговска сделка</strong> – при реорганизация, сливане, продажба.</li>
            </ul>
        </div>
        
        <p>Понастоящем личните данни, които събираме, се обработват предимно в Република България и в рамките на Европейското икономическо пространство (ЕИП).</p>
        
        <h3>1.4. Как третираме „специалните лични данни“?</h3>
        <p>Терминът „специални лични данни“ се отнася до данни за расов или етнически произход, политически възгледи, религиозни, философски вярвания, членство в синдикат, биометрични или генетични данни, данни за здравословното състояние или за сексуалния живот.</p>
        <p>Обикновено не събираме чувствителни данни чрез нашите сайтове. В ограничените случаи, в които може да събираме такива данни, ние ще направим това в съответствие с изискванията на закона и/или ще поискаме Вашето съгласие.</p>
        
        <h3>1.5. Какви мерки за сигурност на данните прилагаме?</h3>
        <p>Ние прилагаме организационни, физически и технически мерки за сигурност за всички лични данни, които обработваме. Разполагаме със съответните политики, процедури и насоки за поддържане на поверителността на данните.</p>
        
        <div class="info-box">
            <p><i class="fas fa-shield-alt"></i> <strong>Bookstore притежава сертификат съгласно ISO 27001,</strong> който потвърждава, че спазваме най-високите и строги стандарти за сигурност на информацията.</p>
        </div>
        
        <h3>1.6. Колко време ще се запазват Вашите лични данни?</h3>
        <p>Ще запазим Вашите лични данни само толкова дълго, колкото е необходимо, за изпълнение на целите, за които са били събрани, съгласно следните критерии:</p>
        <div class="privacy-list">
            <ul>
                <li><strong>Запазваме данните Ви, докато имаме текущи взаимоотношения с Вас;</strong></li>
                <li><strong>Ще запазим данните Ви толкова дълго, колкото е необходимо, за да Ви предоставим услуги;</strong></li>
                <li><strong>Запазваме данните Ви толкова дълго, колкото е необходимо, за да се постигне съответствие с нашите законови и договорни задължения.</strong></li>
            </ul>
        </div>
        
        <h3>1.7. Какви права имате относно обработката на личните Ви данни?</h3>
        <p>Вие имате право да:</p>
        <div class="privacy-list">
            <ul>
                <li><strong>Поискате достъп</strong> до личните данни, които обработваме за Вас;</li>
                <li><strong>Поискате коригиране</strong> на личните Ви данни;</li>
                <li><strong>Възразите срещу обработката</strong> на Вашите лични данни;</li>
                <li><strong>Поискате изтриване</strong> на Вашите лични данни;</li>
                <li><strong>Поискате ограничаване</strong> на обработката;</li>
                <li><strong>Поискате преносимост</strong> на Вашите лични данни.</li>
            </ul>
        </div>
        <p>До степента, в която обработването на Вашите лични данни се основава на Вашето съгласие, имате право да оттеглите такова съгласие по всяко време.</p>
        
        <h2>2. КАК ИЗПОЛЗВАМЕ ЛИЧНИ ДАННИ, КОГАТО ПОСЕЩАВАТЕ УЕБСАЙТОВЕТЕ НИ?</h2>
        
        <h3>2.1. Какви лични данни събираме от уебсайтовете?</h3>
        <p>Bookstore събира лични данни чрез своите уебсайтове по два начина: пряко (когато предоставяте лични данни) и непряко (чрез технологията на нашия уебсайт).</p>
        
        <div class="privacy-list">
            <ul>
                <li><strong>Лични данни, които предоставяте</strong> – име и фамилия, имейл адрес, телефон, адрес на доставка, банкова карта;</li>
                <li><strong>Кореспонденция с нас</strong> – запис от телефонни разговори, имейли;</li>
                <li><strong>Публикации и коментари</strong> във форуми;</li>
                <li><strong>Данни за Вашия компютър</strong> – IP адрес, операционна система, вид браузър;</li>
                <li><strong>Данни за посещенията</strong> – страници, които преглеждате, ресурси, до които имате достъп.</li>
            </ul>
        </div>
        
        <h3>2.2. Връзки към уебсайтове на трети страни</h3>
        <p>Нашите уебсайтове могат да включват връзки към сайтове на партньори и програми на трети страни. Ние не поемаме отговорност за уебсайтове или програми на такива трети страни.</p>
        
        <h2>3. ПОЛИТИКА ЗА „БИСКВИТКИ“</h2>
        
        <h3>3.1. Какво представляват „бисквитките“?</h3>
        <p>„Бисквитките“ са текстови файлове, съдържащи малко количество информация, които се изтеглят на Вашия компютър или мобилно устройство, когато посещавате даден уебсайт.</p>
        
        <h3>3.2. Защо използваме „бисквитки“?</h3>
        <p>„Бисквитките“ изпълняват много различни задания, като например да Ви позволят ефективно да навигирате между страниците, да запомнят Вашите предпочитания и да подобрят практическата Ви работа като потребител.</p>
        
        <h3>3.3. Как да управлявате „бисквитките“?</h3>
        <p>Ако искате да премахнете или блокирате „бисквитките“, можете да направите това чрез настройките на браузъра си. Моля, имайте предвид, че това може да окаже влияние върху функционалността на уебсайта.</p>
        
        <h3>3.4. Видове „бисквитки“, които използваме</h3>
        
        <div class="cookie-categories">
            <div class="cookie-category">
                <h4>Строго необходими (задължителни)</h4>
                <table>
                    <tr>
                        <td class="cookie-name">PHPSESSID</td>
                        <td>Тази бисквитка е родна за PHP приложения. Използва се за съхраняване и идентифициране на уникален идентификатор на потребителска сесия. Бисквитката е сесийна и се изтрива при затваряне на браузъра.</td>
                    </tr>
                </table>
            </div>
            
            <div class="cookie-category">
                <h4>Функционални бисквитки</h4>
                <table>
                    <tr>
                        <td class="cookie-name">mage-messages</td>
                        <td>Използва се за проследяване на съобщения за грешка и други известия.</td>
                    </tr>
                    <tr>
                        <td class="cookie-name">recently_viewed_product</td>
                        <td>Използва се за съхраняване на наскоро разгледани продукти.</td>
                    </tr>
                    <tr>
                        <td class="cookie-name">form_key</td>
                        <td>Използва се за проследяване на изпращанията на формуляри.</td>
                    </tr>
                </table>
            </div>
            
            <div class="cookie-category">
                <h4>Аналитични бисквитки</h4>
                <table>
                    <tr>
                        <td class="cookie-name">_ga</td>
                        <td>Използва се от Google Analytics за разграничаване на потребителите.</td>
                    </tr>
                    <tr>
                        <td class="cookie-name">_gid</td>
                        <td>Използва се от Google Analytics за разграничаване на потребителите.</td>
                    </tr>
                    <tr>
                        <td class="cookie-name">_gat</td>
                        <td>Използва се за ограничаване на честотата на заявките.</td>
                    </tr>
                </table>
            </div>
            
            <div class="cookie-category">
                <h4>Рекламни (маркетингови) бисквитки</h4>
                <table>
                    <tr>
                        <td class="cookie-name">_fbp</td>
                        <td>Използва се от Facebook за показване на реклами.</td>
                    </tr>
                    <tr>
                        <td class="cookie-name">_gcl_au</td>
                        <td>Използва се от Google Tag Manager за експериментиране на ефективността на рекламите.</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <h2>4. КАК ИЗПОЛЗВАМЕ ЛИЧНИ ДАННИ ЗА МАРКЕТИНГОВИ ЦЕЛИ?</h2>
        
        <p>Изпращаме търговски съобщения на физически лица в клиентски или други компании, с които искаме да развием или поддържаме бизнес отношения, в съответствие с приложимите закони за маркетинг.</p>
        
        <div class="privacy-list">
            <ul>
                <li><strong>Източници на маркетингови данни</strong> – служители на клиенти, партньори, публични източници, социални медии;</li>
                <li><strong>Целеви имейли</strong> – включват пикселни маркери за проследяване на отваряне и кликване;</li>
                <li><strong>Бази данни за управление на връзките с клиентите</strong> – технология за управление и проследяване на маркетингови усилия.</li>
            </ul>
        </div>
        
        <p>Можете да упражните правото си да изразите несъгласие с получаване на маркетингови съобщения по всяко време, като се свържете с нас.</p>
        
        <div class="contact-box">
            <h3><i class="fas fa-user-shield"></i> СВЪРЖЕТЕ СЕ С НАС</h3>
            <p><i class="fas fa-phone"></i> <strong>Телефон:</strong> 02 123 4567</p>
            <p><i class="fas fa-envelope"></i> <strong>Имейл:</strong> info@bookstore.bg</p>
            <p><i class="fas fa-user-tie"></i> <strong>Длъжностно лице по защита на данните</strong></p>
            <p style="margin-top: 20px; font-size: 0.95rem;">Ако имате въпрос относно обработката на лични данни, желаете да упражните правата си или да подадете жалба, моля свържете се с нас.</p>
        </div>
        
        <div class="last-updated">
            <i class="fas fa-calendar-alt"></i> Настоящата политика за поверителност е последно актуализирана на 15.12.2022 г.
        </div>
        
        <div class="privacy-actions">
            <a href="javascript:void(0);" class="privacy-btn privacy-btn-primary" onclick="acceptCookies()">
                <i class="fas fa-check-circle"></i> Приемам
            </a>
            <a href="FAQ.php" class="privacy-btn privacy-btn-secondary">
                <i class="fas fa-question-circle"></i> Често задавани въпроси
            </a>
            <a href="index.php" class="privacy-btn privacy-btn-secondary" style="border-color: #6c757d;">
                <i class="fas fa-home"></i> Начало
            </a>
        </div>
    </div>
</div>

<script>
function acceptCookies() {
    document.cookie = "cookies_accepted=true; max-age=31536000; path=/";
    showMessage('✓ Благодарим Ви! Вашето съгласие е записано.');
}

function showMessage(text) {
    // Премахваме старото съобщение ако има такова
    let oldMsg = document.querySelector('.cookie-message');
    if (oldMsg) oldMsg.remove();
    
    // Създаваме ново съобщение
    let msg = document.createElement('div');
    msg.className = 'cookie-message';
    msg.innerHTML = text;
    msg.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        background: #e60000;
        color: white;
        border-radius: 6px;
        z-index: 10000;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        animation: slideIn 0.3s ease;
        font-weight: 500;
        font-size: 1rem;
    `;
    
    document.body.appendChild(msg);
    
    // Автоматично скриване след 3 секунди
    setTimeout(() => {
        msg.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => msg.remove(), 300);
    }, 3000);
}

// Добавяне на CSS анимации
if (!document.querySelector('#cookie-animations')) {
    const style = document.createElement('style');
    style.id = 'cookie-animations';
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
}

// За бутон "Свържете се с нас" - води към contact.php (вече работи)
// За бутон "Начало" - води към index.php (вече работи)
</script>

<?php include 'footer.php'; ?>