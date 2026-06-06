<?php

/**
 * WhatsApp message templates — AR + EN
 * Placeholders: {name} {date} {time} {doctor} {service} {phone} {ref}
 */
return [

    'appointment_confirmation' => [
        'en' => "Hi {name} 👋\n\nYour appointment at *Dental Center* is confirmed:\n\n📅 Date: {date}\n🕐 Time: {time}\n👨‍⚕️ Doctor: {doctor}\n🦷 Service: {service}\n📋 Reference: {ref}\n\nNeed to reschedule? Call us: {phone}",
        'ar' => "مرحباً {name} 👋\n\nتم تأكيد موعدك في *مركز يورو لطب الأسنان*:\n\n📅 التاريخ: {date}\n🕐 الوقت: {time}\n👨‍⚕️ الطبيب: {doctor}\n🦷 الخدمة: {service}\n📋 رقم الحجز: {ref}\n\nللتغيير أو الاستفسار اتصل بنا: {phone}",
    ],

    'appointment_reminder' => [
        'en' => "Reminder ⏰\n\nHi {name}, you have an appointment *tomorrow* at Dental Center:\n\n📅 {date} at {time}\n👨‍⚕️ Dr. {doctor}\n\nPlease arrive 5 minutes early. See you soon! 😊\nTo reschedule: {phone}",
        'ar' => "تذكير ⏰\n\nمرحباً {name}، لديك موعد *غداً* في مركز يورو لطب الأسنان:\n\n📅 {date} الساعة {time}\n👨‍⚕️ د. {doctor}\n\nيرجى الحضور قبل 5 دقائق. نراك قريباً! 😊\nللتغيير: {phone}",
    ],

    'reschedule_notice' => [
        'en' => "Appointment Rescheduled ✅\n\nHi {name}, your appointment at Dental Center has been updated:\n\n📅 New Date: {date}\n🕐 New Time: {time}\n👨‍⚕️ Doctor: {doctor}\n📋 New Reference: {ref}\n\nQuestions? Call: {phone}",
        'ar' => "تم تغيير الموعد ✅\n\nمرحباً {name}، تم تحديث موعدك في مركز يورو لطب الأسنان:\n\n📅 التاريخ الجديد: {date}\n🕐 الوقت الجديد: {time}\n👨‍⚕️ الطبيب: {doctor}\n📋 رقم الحجز الجديد: {ref}\n\nللاستفسار اتصل: {phone}",
    ],

    'follow_up' => [
        'en' => "Hi {name} 👋\n\nWe hope you're feeling well after your visit to *Dental Center* on {date}.\n\nDo you have any questions or concerns? We're here to help.\n📞 {phone}",
        'ar' => "مرحباً {name} 👋\n\nنأمل أنك بخير بعد زيارتك لـ *مركز يورو لطب الأسنان* بتاريخ {date}.\n\nهل لديك أي أسئلة أو استفسارات؟ نحن هنا للمساعدة.\n📞 {phone}",
    ],

    'cancellation' => [
        'en' => "Appointment Cancelled ❌\n\nHi {name}, your appointment on {date} at {time} at Dental Center has been cancelled.\n\nTo book a new appointment: {phone}",
        'ar' => "تم إلغاء الموعد ❌\n\nمرحباً {name}، تم إلغاء موعدك بتاريخ {date} الساعة {time} في مركز يورو لطب الأسنان.\n\nلحجز موعد جديد: {phone}",
    ],
];
