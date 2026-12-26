<?php
/**
 * Bazadakı məzmunun hazır tərcümələri.
 *
 * Buradakı mətnlər tema yeniləndikdə saytdakı məhsul, xidmət və rəylərə
 * yazılır (admin paneldə əl ilə dəyişdirilənlərə toxunulmur).
 *
 * Açar — Azərbaycanca başlıq.
 *
 * @package FIXIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Səhifə, menyu və başlıq tərcümələri.
 *
 * @return array AZ mətn => tərcümə (hazırkı dildə).
 */
function fixit_title_translations() {
	$lang = fixit_lang();

	$map = array(
		// Səhifələr və menyu.
		'Ana səhifə'                    => array( 'en' => 'Home', 'ru' => 'Главная' ),
		'Xidmətlər'                     => array( 'en' => 'Services', 'ru' => 'Услуги' ),
		'Məhsullar'                     => array( 'en' => 'Products', 'ru' => 'Продукты' ),
		'Haqqımızda'                    => array( 'en' => 'About us', 'ru' => 'О нас' ),
		'Əlaqə'                         => array( 'en' => 'Contact', 'ru' => 'Контакты' ),
		'Uzaqdan qoşulma'               => array( 'en' => 'Remote access', 'ru' => 'Удалённый доступ' ),
		'Məxfilik siyasəti'             => array( 'en' => 'Privacy policy', 'ru' => 'Политика конфиденциальности' ),
		'Fixit Remote server qurulumu'  => array( 'en' => 'Fixit Remote server setup', 'ru' => 'Установка сервера Fixit Remote' ),
		'Uzaqdan dəstək'                => array( 'en' => 'Remote support', 'ru' => 'Удалённая поддержка' ),
		'Fixit Remote — Məxfilik siyasəti' => array( 'en' => 'Fixit Remote — Privacy policy', 'ru' => 'Fixit Remote — Политика конфиденциальности' ),
		'Fixit Remote — Lisenziya müqaviləsi' => array( 'en' => 'Fixit Remote — License agreement', 'ru' => 'Fixit Remote — Лицензионное соглашение' ),
		'Fixit Remote — İstifadəçi təlimatı' => array( 'en' => 'Fixit Remote — User guide', 'ru' => 'Fixit Remote — Руководство пользователя' ),
		'FIXIT Ticket: Məxfilik siyasəti' => array( 'en' => 'FIXIT Ticket: Privacy policy', 'ru' => 'FIXIT Ticket: Политика конфиденциальности' ),

		// Məhsullar.
		'FIXIT Sorğu Sistemi'           => array( 'en' => 'FIXIT Helpdesk', 'ru' => 'FIXIT Служба заявок' ),
		'Fixit Remote'                  => array( 'en' => 'Fixit Remote', 'ru' => 'Fixit Remote' ),
		'FIXIT Şəbəkə Monitorinqi'      => array( 'en' => 'FIXIT Network Monitoring', 'ru' => 'FIXIT Мониторинг сети' ),

		// Xidmətlər.
		'Şəbəkə və Təhlükəsizlik'       => array( 'en' => 'Network and Security', 'ru' => 'Сети и безопасность' ),
		'Veb Saytların Hazırlanması'    => array( 'en' => 'Website Development', 'ru' => 'Разработка сайтов' ),
		'İT Dəstək Xidməti'             => array( 'en' => 'IT Support', 'ru' => 'IT-поддержка' ),
		'IP Telefoniya'                 => array( 'en' => 'IP Telephony', 'ru' => 'IP-телефония' ),
		'Korporativ Mail Sistemləri'    => array( 'en' => 'Corporate Mail Systems', 'ru' => 'Корпоративная почта' ),
		'Bulud Serverlər'               => array( 'en' => 'Cloud Servers', 'ru' => 'Облачные серверы' ),

		// Fərdiləşdir panelinin standart mətnləri.
		'Biznesiniz üçün <span>etibarlı İKT</span> infrastrukturu' => array(
			'en' => 'Reliable <span>ICT infrastructure</span> for your business',
			'ru' => 'Надёжная <span>ИКТ-инфраструктура</span> для вашего бизнеса',
		),
		'Şəbəkə və təhlükəsizlik, veb saytlar, bulud serverlər, korporativ mail və IP telefoniya: bütün texnoloji ehtiyaclarınız üçün vahid tərəfdaş.' => array(
			'en' => 'Network and security, websites, cloud servers, corporate mail and IP telephony: one partner for all your technology needs.',
			'ru' => 'Сети и безопасность, сайты, облачные серверы, корпоративная почта и IP-телефония: один партнёр для всех технологических задач.',
		),
		'Bakı, Nərimanov ray.'                   => array( 'en' => 'Baku, Narimanov district', 'ru' => 'Баку, Наримановский район' ),
		'Həftənin 5 günü, 09:00 – 18:00'         => array( 'en' => '5 days a week, 09:00 – 18:00', 'ru' => '5 дней в неделю, 09:00 – 18:00' ),
		'Həftənin 7 günü, 09:00 – 20:00'         => array( 'en' => '7 days a week, 09:00 – 20:00', 'ru' => '7 дней в неделю, 09:00 – 20:00' ),

		// Sayt adı və şüarı (Ayarlar → Ümumi).
		'FIXIT — Peşəkar İKT Xidmətləri'         => array( 'en' => 'FIXIT — Professional ICT Services', 'ru' => 'FIXIT — Профессиональные ИКТ-услуги' ),
		'Fixit – Informasiya Texnologiyalari'    => array( 'en' => 'Fixit – Information Technology', 'ru' => 'Fixit – Информационные технологии' ),
		'Fixit - Informasiya Texnologiyalari'    => array( 'en' => 'Fixit - Information Technology', 'ru' => 'Fixit - Информационные технологии' ),
		'Informasiya Texnologiyalari'            => array( 'en' => 'Information Technology', 'ru' => 'Информационные технологии' ),
		'İnformasiya Texnologiyaları'            => array( 'en' => 'Information Technology', 'ru' => 'Информационные технологии' ),

		// Şəhərlər (rəylərdə).
		'Bakı'                          => array( 'en' => 'Baku', 'ru' => 'Баку' ),
	);

	$out = array();
	foreach ( $map as $az => $translations ) {
		if ( isset( $translations[ $lang ] ) ) {
			$out[ $az ] = $translations[ $lang ];
		}
	}

	return $out;
}

/**
 * Məhsul, xidmət və rəylərin tərcümələri.
 *
 * @return array AZ başlıq => dil => sahələr.
 */
function fixit_content_translations() {
	return array(

		/* ==================== MƏHSULLAR ==================== */

		'FIXIT Sorğu Sistemi' => array(
			'en' => array(
				'title'    => 'FIXIT Helpdesk',
				'short'    => 'Customer requests (Ticket) and your team\'s internal work (Task) on one platform: email, portal, Telegram, SLA, board and time tracking. On your own server or in our cloud.',
				'chips'    => 'Ticket + Task, On-premise and cloud, Email and Telegram, Customer portal, SLA, Time tracking, Android app, Works with FIXIT Remote',
				'features' => implode(
					"\n",
					array(
						'Ticket: requests from email, the customer portal, Telegram and the web form in one place',
						'Task: your team\'s internal work — board, checklists, dependencies, recurring tasks',
						'SLA counted in business hours, time tracking and monthly reports',
						'Turn a request into a task in one click — the two stay linked',
						'Sign in with a domain (Active Directory) account, two-step login, audit log',
						'Android app, and one click from a request to the user\'s computer with FIXIT Remote',
					)
				),
				'body'     => 'Customer requests (Ticket) and your team\'s own work (Task) live in the same system: the customer writes by email, through the portal or Telegram, your team answers, splits the work into tasks and records the time spent. The system can be shaped around the way your company works.',
			),
			'ru' => array(
				'title'    => 'FIXIT Служба заявок',
				'short'    => 'Обращения клиентов (Ticket) и внутренние задачи команды (Task) на одной платформе: почта, портал, Telegram, SLA, доска и учёт времени. На вашем сервере или в нашем облаке.',
				'chips'    => 'Ticket + Task, On-premise и облако, Почта и Telegram, Клиентский портал, SLA, Учёт времени, Android-приложение, Связка с FIXIT Remote',
				'features' => implode(
					"\n",
					array(
						'Ticket: обращения с почты, клиентского портала, Telegram и веб-формы в одном месте',
						'Task: внутренние задачи команды — доска, чек-листы, зависимости, повторяющиеся работы',
						'SLA по рабочим часам, учёт времени и ежемесячный отчёт',
						'Из обращения — задача в один клик, связь между ними сохраняется',
						'Вход под доменной учётной записью (Active Directory), двухэтапный вход, журнал аудита',
						'Android-приложение и подключение к компьютеру пользователя прямо из заявки через FIXIT Remote',
					)
				),
				'body'     => 'Обращения клиентов (Ticket) и собственные задачи команды (Task) находятся в одной системе: клиент пишет по почте, через портал или Telegram, команда отвечает, распределяет работу в виде задач и фиксирует затраченное время. Систему можно подстроить под рабочие процессы вашей компании.',
			),
		),

		'Fixit Remote' => array(
			'en' => array(
				'title'    => 'Fixit Remote',
				'short'    => 'Remote support and fleet management in one system: inventory, scripts, software deployment, monitoring. Runs on your own server or in our cloud, with no limit on the number of operators.',
				'chips'    => 'On-premise and cloud, Windows and Linux, Scripts, Software deployment, Monitoring, Mobile app, Session log',
				'features' => implode(
					"\n",
					array(
						'View and control the screen: file transfer, chat, session recording',
						'Inventory, System Manager and scripts: manage without connecting to the screen',
						'Software deployment and Windows / Linux updates from one place',
						'Monitoring rules and an alert center',
						'The agent connects to the server itself: no ports to open on the computers',
						'Every session and command is logged; SSO, AD and two-step login',
					)
				),
				'body'     => 'A system for connecting to company computers remotely, helping users and managing the whole fleet from one panel: inventory, scripts, software deployment and monitoring. The server runs inside your company or in our cloud, and the agents connect to it themselves, so no ports need to be opened on employee computers.',
			),
			'ru' => array(
				'title'    => 'Fixit Remote',
				'short'    => 'Удалённая поддержка и управление парком компьютеров в одной системе: инвентаризация, скрипты, распространение ПО, мониторинг. Работает на вашем сервере или в нашем облаке, число операторов не ограничено.',
				'chips'    => 'On-premise и облако, Windows и Linux, Скрипты, Распространение ПО, Мониторинг, Мобильное приложение, Журнал сессий',
				'features' => implode(
					"\n",
					array(
						'Просмотр и управление экраном: передача файлов, чат, запись сессии',
						'Инвентаризация, System Manager и скрипты: управление без подключения к экрану',
						'Распространение ПО и обновления Windows / Linux из одного места',
						'Правила мониторинга и центр оповещений',
						'Агент сам подключается к серверу: порты на компьютерах открывать не нужно',
						'Каждая сессия и команда записываются в журнал; SSO, AD и двухэтапный вход',
					)
				),
				'body'     => 'Система для удалённого подключения к компьютерам компании, помощи пользователям и управления всем парком из одной панели: инвентаризация, скрипты, распространение ПО и мониторинг. Сервер работает в вашей компании или в нашем облаке, агенты сами подключаются к нему, поэтому открывать порты на компьютерах сотрудников не нужно.',
			),
		),

		'FIXIT Şəbəkə Monitorinqi' => array(
			'en' => array(
				'title'    => 'FIXIT Network Monitoring',
				'short'    => 'A monitoring and analytics tool that watches devices, interfaces and VPN tunnels non-stop and warns you about an outage before you notice it.',
				'chips'    => 'On-premise and cloud, SNMP, FortiGate, Telegram, WhatsApp, Email',
				'features' => implode(
					"\n",
					array(
						'Continuous monitoring of devices, interfaces and VPN tunnels',
						'Uptime statistics, an outage timeline and a report on the weakest points',
						'Modular analytics board: every user arranges the blocks they need',
						'Notification channels: Telegram, email (SMTP), WhatsApp and desktop — each event can be switched on separately',
					)
				),
				'body'     => 'A tool that shows exactly what stopped working in your network, when and for how long. As soon as an outage happens a notification goes to the channel you chose, the event is written to the history and appears in the uptime report.',
			),
			'ru' => array(
				'title'    => 'FIXIT Мониторинг сети',
				'short'    => 'Инструмент мониторинга и аналитики: непрерывно следит за устройствами, интерфейсами и VPN-туннелями и сообщает о сбое раньше, чем вы его заметите.',
				'chips'    => 'On-premise и облако, SNMP, FortiGate, Telegram, WhatsApp, Почта',
				'features' => implode(
					"\n",
					array(
						'Непрерывный контроль устройств, интерфейсов и VPN-туннелей',
						'Статистика доступности, лента сбоев и отчёт по самым проблемным точкам',
						'Модульная панель аналитики: каждый пользователь собирает нужные ему блоки',
						'Каналы уведомлений: Telegram, почта (SMTP), WhatsApp и рабочий стол — каждое событие включается отдельно',
					)
				),
				'body'     => 'Инструмент, который точно показывает, что в вашей сети остановилось, когда и на какое время. Как только происходит сбой, уведомление уходит в выбранный канал, событие записывается в историю и попадает в отчёт о доступности.',
			),
		),

		/* ==================== XİDMƏTLƏR ==================== */

		'Şəbəkə və Təhlükəsizlik' => array(
			'en' => array(
				'title'    => 'Network and Security',
				'short'    => 'We build and protect your office network: internet, Wi-Fi, firewall and secure access (VPN) for remote staff. We keep a constant eye on the network.',
				'chips'    => 'Firewall, VPN, Wi-Fi, MikroTik, Monitoring',
				'features' => implode(
					"\n",
					array(
						'Office network design and setup',
						'Firewall and access rule configuration',
						'VPN for remote staff and branches',
						'Separate guest and staff Wi-Fi networks',
						'Network monitoring and regular checks',
					)
				),
				'body'     => 'We build your company network to fit your needs: the internet line, router and firewall, Wi-Fi and access to servers are set up to one plan. Remote staff and branches connect to the office securely over VPN, and guest Wi-Fi is kept apart from the staff network. After that we watch how the network runs and do updates and checks on time.',
			),
			'ru' => array(
				'title'    => 'Сети и безопасность',
				'short'    => 'Строим и защищаем офисную сеть: интернет, Wi-Fi, межсетевой экран и безопасный доступ (VPN) для удалённых сотрудников. Постоянно следим за состоянием сети.',
				'chips'    => 'Firewall, VPN, Wi-Fi, MikroTik, Мониторинг',
				'features' => implode(
					"\n",
					array(
						'Проектирование и построение офисной сети',
						'Настройка межсетевого экрана и правил доступа',
						'VPN для удалённых сотрудников и филиалов',
						'Раздельные гостевая и рабочая сети Wi-Fi',
						'Мониторинг сети и регулярные проверки',
					)
				),
				'body'     => 'Строим сеть компании под ваши задачи: интернет-канал, роутер и межсетевой экран, Wi-Fi и доступ к серверам настраиваются по единому плану. Удалённые сотрудники и филиалы подключаются к офису через защищённый VPN, гостевой Wi-Fi отделён от рабочей сети. Дальше следим за работой сети и вовремя проводим обновления и проверки.',
			),
		),

		'Veb Saytların Hazırlanması' => array(
			'en' => array(
				'title'    => 'Website Development',
				'short'    => 'We build modern, fast websites for your company that work well on phones. We launch the site and keep supporting it afterwards.',
				'chips'    => 'Corporate website, Multilingual website, SEO, Domain and hosting, Technical support',
				'features' => implode(
					"\n",
					array(
						'Corporate and presentation websites',
						'Content in Azerbaijani, English and Russian',
						'Looks right on phones, tablets and computers',
						'Ready for search engines (SEO)',
						'Domain, hosting, SSL and regular updates',
					)
				),
				'body'     => 'We build a website that fits what your company does: first we learn what you want to show, then agree the structure, design and texts with you. The site opens just as well on a phone as on a computer, is ready for search engines and can work in several languages. After launch we also take care of the domain, hosting, security and updates.',
			),
			'ru' => array(
				'title'    => 'Разработка сайтов',
				'short'    => 'Создаём для вашей компании современные и быстрые сайты, удобные на телефоне. Запускаем сайт и дальше поддерживаем его технически.',
				'chips'    => 'Корпоративный сайт, Многоязычный сайт, SEO, Домен и хостинг, Техподдержка',
				'features' => implode(
					"\n",
					array(
						'Корпоративные сайты и сайты-презентации',
						'Контент на азербайджанском, английском и русском',
						'Корректный вид на телефоне, планшете и компьютере',
						'Подготовка к поисковым системам (SEO)',
						'Домен, хостинг, SSL и регулярные обновления',
					)
				),
				'body'     => 'Создаём сайт под задачи вашей компании: сначала выясняем, что вы хотите показать, затем согласовываем с вами структуру, дизайн и тексты. Сайт одинаково удобно открывается на телефоне и компьютере, готов к поисковым системам и может работать на нескольких языках. После запуска берём на себя домен, хостинг, безопасность и обновления.',
			),
		),

		'İT Dəstək Xidməti' => array(
			'en' => array(
				'title'    => 'IT Support',
				'short'    => 'We provide complete support and solutions for your company\'s IT infrastructure, making your technology safer and more effective.',
				'chips'    => 'Outsourced IT, Remote support, On-site support, Monthly audit',
				'features' => implode(
					"\n",
					array(
						'A full review of the company\'s IT infrastructure',
						'Existing problems solved in a systematic way',
						'Remote and on-site support',
						'A general technical check once a month',
						'Analysis and optimisation of IT costs',
					)
				),
				'body'     => 'When you use our IT support service, your company\'s infrastructure is reviewed in full first and the problems accumulated until then are fixed. After that you get remote and on-site support, a general check once a month, plus analysis and optimisation of your IT costs.',
			),
			'ru' => array(
				'title'    => 'IT-поддержка',
				'short'    => 'Всесторонняя поддержка и решения для IT-инфраструктуры вашей компании — технологические процессы становятся безопаснее и эффективнее.',
				'chips'    => 'IT на аутсорсе, Удалённая поддержка, Выезд на место, Ежемесячный аудит',
				'features' => implode(
					"\n",
					array(
						'Полная проверка IT-инфраструктуры компании',
						'Системное решение накопившихся проблем',
						'Удалённая поддержка и выезд на место',
						'Общая техническая проверка раз в месяц',
						'Анализ и оптимизация IT-расходов',
					)
				),
				'body'     => 'При подключении услуги IT-поддержки мы сначала полностью проверяем инфраструктуру компании и устраняем накопившиеся проблемы. Далее обеспечиваем удалённую поддержку и выезд на место, ежемесячную общую проверку, а также анализ и оптимизацию IT-расходов.',
			),
		),

		'IP Telefoniya' => array(
			'en' => array(
				'title'    => 'IP Telephony',
				'short'    => 'We make office communication easier with IP phone systems, so your work becomes more flexible and productive.',
				'chips'    => '3CX, Yeastar, IVR, Conference call',
				'features' => implode(
					"\n",
					array(
						'Centralised call management',
						'Automated answering systems (IVR)',
						'Video conferences and group calls',
						'Cloud or on-premise server, your choice',
						'Call recording and reports',
					)
				),
				'body'     => 'We build effective and affordable communication systems with modern IP telephony. Working mainly with the 3CX and Yeastar platforms, we provide call management, automated answering, conference calls and other advanced features. 3CX is a flexible platform that integrates deeply and can run in the cloud or on a local server; Yeastar is the optimal choice for small and medium businesses.',
			),
			'ru' => array(
				'title'    => 'IP-телефония',
				'short'    => 'Упрощаем офисную связь с помощью IP-телефонии — работа становится гибче и продуктивнее.',
				'chips'    => '3CX, Yeastar, IVR, Конференц-связь',
				'features' => implode(
					"\n",
					array(
						'Централизованное управление звонками',
						'Автоматические системы ответа (IVR)',
						'Видеоконференции и групповые звонки',
						'Облако или локальный сервер — на ваш выбор',
						'Запись звонков и отчёты',
					)
				),
				'body'     => 'Мы строим эффективные и выгодные системы связи на базе современной IP-телефонии. В основном используем платформы 3CX и Yeastar: управление звонками, автоматические системы ответа, конференц-связь и другие возможности. 3CX — гибкая платформа с глубокой интеграцией, работает в облаке или на локальном сервере; Yeastar — оптимальный выбор для малого и среднего бизнеса.',
			),
		),

		'Korporativ Mail Sistemləri' => array(
			'en' => array(
				'title'    => 'Corporate Mail Systems',
				'short'    => 'Our email services keep your communication secure and fast, with full management support for your mail systems.',
				'chips'    => 'Kerio, Own domain, Spam filter, Archiving',
				'features' => implode(
					"\n",
					array(
						'Professional email addresses on your company domain',
						'Encryption of data and spam filtering',
						'Full compatibility with mobile devices',
						'Automatic backup and archiving',
					)
				),
				'body'     => 'Corporate mail is the main tool for effective and secure communication between a company\'s employees. Professional emails sent from the company name build reliable contact with customers and partners. Solutions such as Kerio Mail Server work with mobile devices and different email clients, while automatic backup and archiving reduce the risk of data loss to a minimum.',
			),
			'ru' => array(
				'title'    => 'Корпоративная почта',
				'short'    => 'Наши почтовые решения делают обмен информацией безопасным и оперативным, с полной поддержкой управления почтовыми системами.',
				'chips'    => 'Kerio, Свой домен, Спам-фильтр, Архивирование',
				'features' => implode(
					"\n",
					array(
						'Профессиональные адреса на домене компании',
						'Шифрование данных и фильтрация спама',
						'Полная совместимость с мобильными устройствами',
						'Автоматическое резервное копирование и архивирование',
					)
				),
				'body'     => 'Корпоративная почта — основной инструмент эффективного и безопасного общения между сотрудниками компании. Письма от имени компании формируют надёжную связь с клиентами и партнёрами. Решения вроде Kerio Mail Server совместимы с мобильными устройствами и разными почтовыми клиентами, а автоматическое резервное копирование и архивирование сводят риск потери данных к минимуму.',
			),
		),

		'Bulud Serverlər' => array(
			'en' => array(
				'title'    => 'Cloud Servers',
				'short'    => 'Cloud servers built on modern technology give you secure data storage with fast and dependable service.',
				'chips'    => 'Scaling, Backup, Remote management',
				'features' => implode(
					"\n",
					array(
						'Flexibility: resources can be scaled up or down',
						'Cost effective: no physical hardware expense',
						'Automatic backup and data recovery',
						'Secure remote access from any device',
					)
				),
				'body'     => 'Cloud servers offer the most modern technology for storing and managing data. Unlike traditional physical servers they are managed over the internet, which gives you far more flexibility and efficiency.',
			),
			'ru' => array(
				'title'    => 'Облачные серверы',
				'short'    => 'Облачные серверы на современных технологиях обеспечивают безопасное хранение данных, высокую скорость и стабильность.',
				'chips'    => 'Масштабирование, Резервные копии, Удалённое управление',
				'features' => implode(
					"\n",
					array(
						'Гибкость: ресурсы можно увеличивать и уменьшать',
						'Выгодно: нет расходов на физическое оборудование',
						'Автоматические резервные копии и восстановление данных',
						'Безопасный удалённый доступ с любого устройства',
					)
				),
				'body'     => 'Облачные серверы предлагают самые современные технологии хранения и управления данными. В отличие от традиционных физических серверов они управляются через интернет, что даёт заметно больше гибкости и эффективности.',
			),
		),

		/* ==================== RƏYLƏR ==================== */

	);
}
