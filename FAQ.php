<?php
$page_title = 'Често задавани въпроси - BookStore';
include 'header.php';
?>

<style>
/* ============================================
   ЧЕСТО ЗАДАВАНИ ВЪПРОСИ - СТИЛ BOOKSTORE
   ============================================ */

.faq-page {
    max-width: 1000px;
    margin: 40px auto;
    padding: 0 20px;
    font-family: 'Segoe UI', Arial, sans-serif;
    line-height: 1.6;
    color: #333;
}

.faq-content {
    background: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.05);
    border: 1px solid #eaeaea;
}

.faq-page h1 {
    text-align: center;
    color: #e60000;
    margin-bottom: 30px;
    font-size: 2.5rem;
    font-weight: 600;
    padding-bottom: 15px;
    border-bottom: 3px solid #e60000;
}

/* Категории въпроси */
.faq-category {
    margin-bottom: 40px;
}

.faq-category h2 {
    color: #222;
    margin: 0 0 20px 0;
    font-size: 1.8rem;
    padding-left: 15px;
    border-left: 5px solid #e60000;
}

/* FAQ айтем */
.faq-item {
    margin-bottom: 20px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: #fafafa;
}

.faq-item:hover {
    border-color: #e60000;
    box-shadow: 0 5px 15px rgba(230, 0, 0, 0.05);
}

.faq-question {
    padding: 18px 25px;
    background: white;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
    color: #333;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.faq-question:hover {
    background: #fff5f5;
    border-left: 4px solid #e60000;
}

.faq-question i {
    color: #e60000;
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.faq-question.active i {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0 25px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
    background: #fcfcfc;
    border-top: 0px solid #e0e0e0;
}

.faq-answer.show {
    padding: 20px 25px;
    max-height: 500px;
    border-top: 1px solid #e0e0e0;
}

.faq-answer p {
    margin: 0 0 10px 0;
    color: #555;
}

.faq-answer p:last-child {
    margin-bottom: 0;
}

.faq-answer ul, .faq-answer ol {
    margin: 10px 0 0 0;
    padding-left: 25px;
}

.faq-answer li {
    margin-bottom: 5px;
    color: #555;
}

.faq-answer .note {
    background: #fff9e6;
    border-left: 4px solid #ffc107;
    padding: 15px;
    margin: 15px 0 5px;
    border-radius: 4px;
    font-style: italic;
}

.faq-answer .important {
    background: #fff5f5;
    border-left: 4px solid #e60000;
    padding: 15px;
    margin: 15px 0 5px;
    border-radius: 4px;
    font-weight: 500;
}

.faq-answer .important i {
    color: #e60000;
    margin-right: 8px;
}

/* Бързи връзки */
.quick-links {
    margin-top: 50px;
    padding: 30px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    border-left: 5px solid #e60000;
}

.quick-links h3 {
    color: #222;
    margin: 0 0 20px 0;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.quick-links h3 i {
    color: #e60000;
}

.quick-links-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.quick-link-item {
    background: white;
    padding: 20px;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    border: 1px solid #e0e0e0;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 15px;
}

.quick-link-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(230, 0, 0, 0.1);
    border-color: #e60000;
}

.quick-link-item i {
    font-size: 1.8rem;
    color: #e60000;
    width: 40px;
    text-align: center;
}

.quick-link-item span {
    font-weight: 500;
}

/* Контактна секция */
.contact-section {
    margin-top: 40px;
    padding: 30px;
    background: #2c3e50;
    color: white;
    border-radius: 10px;
    text-align: center;
}

.contact-section h3 {
    color: white;
    margin: 0 0 15px 0;
    font-size: 1.8rem;
}

.contact-section p {
    margin: 10px 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: #ecf0f1;
}

.contact-section i {
    color: #e60000;
    width: 25px;
}

.contact-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.contact-btn {
    padding: 12px 30px;
    background: white;
    color: #333;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 2px solid white;
}

.contact-btn:hover {
    background: #e60000;
    color: white;
    border-color: #e60000;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.contact-btn i {
    color: #e60000;
    transition: color 0.3s ease;
}

.contact-btn:hover i {
    color: white;
}

/* Адаптивност */
@media (max-width: 768px) {
    .faq-content {
        padding: 25px;
    }
    
    .faq-page h1 {
        font-size: 2rem;
    }
    
    .faq-category h2 {
        font-size: 1.5rem;
    }
    
    .faq-question {
        padding: 15px 20px;
        font-size: 1rem;
    }
    
    .faq-answer.show {
        padding: 15px 20px;
    }
    
    .quick-links-grid {
        grid-template-columns: 1fr;
    }
    
    .contact-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .contact-btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .faq-content {
        padding: 20px;
    }
    
    .faq-page h1 {
        font-size: 1.8rem;
    }
    
    .faq-question {
        padding: 12px 15px;
    }
    
    .quick-link-item {
        padding: 15px;
    }
}
</style>

<div class="faq-page">
    <div class="faq-content">
        <h1>Често задавани въпроси</h1>
        
        <!-- Категория: Поръчки и доставка -->
        <div class="faq-category">
            <h2><i class="fas fa-shopping-cart" style="color: #e60000; margin-right: 10px;"></i> Поръчки и доставка</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Какъв е срокът за получаване на поръчката ми от офис?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>След като изпратим Вашата поръчка до офис на куриер, имате <strong>7 дни</strong> за да си я потърсите, след това поръчката се връща към нас и се анулира.</p>
                    <p>Ако изпуснете този срок е нужно да си направите нова поръчка.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Мога ли да си направя поръчка без да се регистрирам?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Да, можете. Има възможност за <strong>поръчка като гост</strong>, но все пак препоръчваме да се възползвате от възможността за регистрация. Така по-лесно ще следите историята и движението на поръчките си.</p>
                    <p>Самата регистрация отнема не повече от 2 минути.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Защо не получавам мейл за потвърждение при успешно завършена поръчка?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Системата ни изпраща автоматично мейл за потвърждение на всяка поръчка. Бъдете много внимателни с изписването на мейл адреса си - ако объркате една буква или символ, няма да получите мейл.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>След като завърша поръчката си, мога ли да добавя или да премахна продукти?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p class="important"><i class="fas fa-exclamation-circle"></i> За съжаление нямаме техническа възможност за добавяне или премахване на продукти от вече завършени поръчки.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Ако съм направил/а повече от една поръчка, има ли възможност да бъдат слети в една?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p class="important"><i class="fas fa-exclamation-circle"></i> Няма техническа възможност за обединение или сливане на поръчки. Всяка поръчка се обработва и изпълнява отделно, според реда на постъпването ѝ.</p>
                    <p>Можем да отменим старата и да си направите нова.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Мога ли да сменя начина на плащане на вече завършена поръчка?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Системата ни не позволява промяна на начина на плащане на вече завършени поръчки. Може да откажете настоящата си поръчка и да направите нова.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Мога ли да си получа или да върна продуктите във физическа книжарница?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p class="important"><i class="fas fa-exclamation-circle"></i> Няма възможност за получаване или връщане на поръчка в наша физическа книжарница. Всички завършени поръчки през онлайн магазина се изпращат с куриер и се връщат по същия начин.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Как мога да поръчам до адрес, а не до офис на куриер?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>За доставка до адрес работим с куриерска компания Спиди. При завършване на поръчката:</p>
                    <ol>
                        <li>Попълнете внимателно всички полета</li>
                        <li>В полето за град, след изписване, <strong>задължително го изберете от появилите се предложения</strong> (пример: изписвате "Соф", изчаквате и избирате "София")</li>
                        <li>Същото важи и за улицата</li>
                        <li>Изберете начин на плащане и <strong>Спиди > Доставка до адрес</strong></li>
                    </ol>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Мога ли да поръчам през телефон или e-mail?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Да, можете да поръчате по телефон или имейл:</p>
                    <ul>
                        <li><strong>Телефон:</strong> 0800 1 25 25 (безплатен)</li>
                        <li><strong>Имейл:</strong> shop@bookstore.bg</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Категория: Промоции и кампании -->
        <div class="faq-category">
            <h2><i class="fas fa-tags" style="color: #e60000; margin-right: 10px;"></i> Промоции и кампании</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Какъв е срокът на доставка за книги по време на промоция -50%?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Срокът за доставка на поръчки, направени по време на промо кампания -50%, е <strong>до 15 работни дни</strong> след приключване на промоцията. Този срок може да бъде удължен допълнително в зависимост от поръчаните продукти и натовареността на електронната книжарница.</p>
                    
                    <div class="important">
                        <p><i class="fas fa-exclamation-circle"></i> <strong>Важно:</strong></p>
                        <ul>
                            <li>Молим да не правите спешни поръчки - не гарантираме изпълнение в по-ранен срок</li>
                            <li>Няма техническа възможност за добавяне или премахване на артикули от вече завършени поръчки</li>
                            <li>Няма възможност за обединяване или сливане на поръчки</li>
                            <li>Всяка поръчка се обработва и доставя отделно, според реда на постъпване</li>
                        </ul>
                    </div>
                    
                    <div class="note">
                        <p><i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i> Предварително се извиняваме, че обработката на огромния обем от поръчки понякога ни възпрепятства да отговаряме на всички телефонни обаждания.</p>
                        <p>Ако не можете да се свържете с нас по телефона, пишете ни на <strong>shop@bookstore.bg</strong> и при първа възможност ще Ви върнем отговор.</p>
                    </div>
                    
                    <p style="margin-top: 15px; font-weight: 500;">Благодарим за разбирането!</p>
                </div>
            </div>
        </div>
        
        <!-- Категория: Е-книги -->
        <div class="faq-category">
            <h2><i class="fas fa-book-open" style="color: #e60000; margin-right: 10px;"></i> Е-книги</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Каква е процедурата при закупуване на Е-книга? Как се сваля?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Процедурата при закупуване на електронна книга е максимално улеснена:</p>
                    
                    <ol>
                        <li><strong>Трябва да имате регистриран профил</strong> в BookStore и да сте логнати в него</li>
                        <li>При избрана електронна книга, единственият начин за разплащане е с карта</li>
                        <li>Веднага след успешно плащане, получавате <strong>линк за сваляне</strong> в профила си и на имейла, който сте посочили</li>
                        <li>Може да свалите един път .epub файл, след това линкът става неактивен</li>
                    </ol>
                    
                    <div class="important">
                        <p><i class="fas fa-exclamation-circle"></i> При проблем със свалянето, моля пишете на <strong>shop@bookstore.bg</strong></p>
                    </div>
                    
                    <p>Може да четете epub версията на почти всяко устройство (телефон, таблет, компютър) с подходящия софтуер. Просто си свалете и инсталирайте който и да е <strong>epub reader</strong>.</p>
                </div>
            </div>
        </div>
        
        <!-- Категория: Плащане -->
        <div class="faq-category">
            <h2><i class="fas fa-credit-card" style="color: #e60000; margin-right: 10px;"></i> Плащане</h2>
            
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Какви са начините на плащане?</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p><strong>Начини на плащане:</strong></p>
                    <ul>
                        <li><strong>Наложен платеж</strong> - при получаване от куриер</li>
                        <li><strong>По банков път</strong> - превод по сметка (за основание посочете номер на поръчка)</li>
                        <li><strong>С карта</strong> - дебитна или кредитна карта (VISA / Mastercard)</li>
                        <li><strong>ePay.bg</strong></li>
                        <li><strong>На каса на EasyPay</strong> или на банкомат (чрез системата B-Pay)</li>
                    </ul>
                </div>
            </div>
        </div>
        
    
        <!-- Контактна секция -->
        <div class="contact-section">
            <h3><i class="fas fa-headset"></i> Не намерихте отговор на въпроса си?</h3>
            <p><i class="fas fa-phone-alt"></i> <strong>Телефон:</strong> 02 123 4567</p>
            <p><i class="fas fa-envelope"></i> <strong>Имейл:</strong> info@bookstore.bg</p>
            <p><i class="fas fa-clock"></i> <strong>Работно време:</strong> Понеделник - Петък: 9:00 - 18:00,

Събота: 10:00 - 16:00</p>
            
            <div class="contact-buttons">
               
                <a href="index.php" class="contact-btn">
                    <i class="fas fa-home"></i> Начало
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFaq(element) {
    // Затваря всички отворени въпроси
    let allAnswers = document.querySelectorAll('.faq-answer');
    let allQuestions = document.querySelectorAll('.faq-question');
    
    // Намира текущия отговор
    let answer = element.nextElementSibling;
    
    // Проверява дали текущият е отворен
    let isOpen = answer.classList.contains('show');
    
    // Затваря всички отговори
    allAnswers.forEach(ans => {
        ans.classList.remove('show');
    });
    
    // Премахва активния клас от всички въпроси
    allQuestions.forEach(que => {
        que.classList.remove('active');
    });
    
    // Ако не беше отворен, отваря го
    if (!isOpen) {
        answer.classList.add('show');
        element.classList.add('active');
    }
}

// Отваря първия въпрос по подразбиране (по желание)
document.addEventListener('DOMContentLoaded', function() {
    // Можете да отворите първия въпрос ако искате
    // let firstQuestion = document.querySelector('.faq-question');
    // if (firstQuestion) {
    //     toggleFaq(firstQuestion);
    // }
});
</script>

<?php include 'footer.php'; ?>