<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Attendance;
use App\Models\Company;
use App\Models\Message;
use App\Models\Notice;
use App\Models\Opportunity;
use App\Models\Report;
use App\Models\Training;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pass = 'password'; // كلمة مرور كل الحسابات التجريبية

        $admin = User::create(['name' => 'منسق التدريب الميداني', 'email' => 'admin@ucas.test', 'password' => $pass, 'role' => 'admin', 'university_id' => 'EMP-001']);

        $sup1 = User::create(['name' => 'د. سامي الأغا', 'email' => 'supervisor@ucas.test', 'password' => $pass, 'role' => 'supervisor', 'university_id' => 'EMP-101', 'major' => 'هندسة البرمجيات']);
        $sup2 = User::create(['name' => 'م. ريم شاهين', 'email' => 'supervisor2@ucas.test', 'password' => $pass, 'role' => 'supervisor', 'university_id' => 'EMP-102', 'major' => 'أمن المعلومات']);

        $companies = [];
        foreach ([
            ['شركة الأفق للبرمجيات', 'company@ucas.test', 'تطوير البرمجيات', 'غزة', 'شركة متخصصة في تطوير تطبيقات الويب والموبايل للشركات المحلية.', 'م. أحمد حلس', 'approved'],
            ['درع للأمن السيبراني', 'company2@ucas.test', 'الأمن السيبراني', 'غزة', 'نقدم خدمات فحص الاختراق وتأمين الشبكات للمؤسسات.', 'م. هبة النجار', 'approved'],
            ['شبكات المستقبل', 'company3@ucas.test', 'الشبكات والاتصالات', 'خانيونس', 'تصميم وتشغيل شبكات المؤسسات ومزودي الإنترنت.', 'م. خالد أبو شعبان', 'approved'],
            ['استوديو بكسل', 'company4@ucas.test', 'التصميم الجرافيكي', 'غزة', 'استوديو تصميم هويات بصرية وواجهات مستخدم.', 'أ. نور حمد', 'pending'],
        ] as [$name, $email, $field, $city, $desc, $contact, $status]) {
            $u = User::create(['name' => $name, 'email' => $email, 'password' => $pass, 'role' => 'company', 'phone' => '0599' . rand(100000, 999999)]);
            $companies[] = Company::create(['user_id' => $u->id, 'name' => $name, 'field' => $field, 'city' => $city, 'description' => $desc, 'contact_person' => $contact, 'status' => $status]);
        }

        $students = [];
        foreach ([
            ['ليان محمد', 'student@ucas.test', '220241001', 'هندسة البرمجيات'],
            ['محمد سالم', 'student2@ucas.test', '220241002', 'أمن المعلومات'],
            ['سارة خالد', 'student3@ucas.test', '220241003', 'هندسة البرمجيات'],
            ['يوسف عادل', 'student4@ucas.test', '220241004', 'الشبكات'],
        ] as [$name, $email, $uid, $major]) {
            $students[] = User::create(['name' => $name, 'email' => $email, 'password' => $pass, 'role' => 'student', 'university_id' => $uid, 'major' => $major, 'phone' => '0597' . rand(100000, 999999)]);
        }

        $ops = [];
        foreach ([
            [0, 'متدرب تطوير ويب (Laravel)', 'العمل مع فريق تطوير الويب على مشاريع حقيقية باستخدام Laravel وMySQL، مع مراجعة الكود أسبوعيًا.', 'هندسة البرمجيات', 3, 120],
            [0, 'متدرب تطوير تطبيقات موبايل', 'المشاركة في تطوير تطبيقات Flutter لعملاء الشركة واختبارها.', 'هندسة البرمجيات', 2, 120],
            [1, 'متدرب فحص اختراق', 'التدرب على فحص تطبيقات الويب والشبكات ضمن بيئات مصرح بها وكتابة التقارير.', 'أمن المعلومات', 2, 150],
            [1, 'متدرب مركز عمليات أمنية (SOC)', 'مراقبة التنبيهات الأمنية وتحليل السجلات باستخدام أدوات SIEM.', 'أمن المعلومات', 1, 150],
            [2, 'متدرب شبكات MikroTik', 'إعداد وصيانة شبكات العملاء، وتجهيز خدمات Hotspot وVLAN.', 'الشبكات', 3, 120],
        ] as [$c, $title, $desc, $major, $seats, $hours]) {
            $ops[] = Opportunity::create(['company_id' => $companies[$c]->id, 'title' => $title, 'description' => $desc, 'major' => $major,
                'seats' => $seats, 'hours_required' => $hours, 'start_date' => now()->addDays(7), 'deadline' => now()->addDays(20)]);
        }

        // تدريب فعّال لليان في شركة الأفق مع المشرف د. سامي
        $app = Application::create(['opportunity_id' => $ops[0]->id, 'student_id' => $students[0]->id, 'note' => 'عندي خبرة في Laravel من مشاريع المساقات.', 'status' => 'accepted']);
        $tr = Training::create(['application_id' => $app->id, 'student_id' => $students[0]->id, 'company_id' => $companies[0]->id, 'supervisor_id' => $sup1->id, 'hours_required' => 120]);
        $tasks = ['التعرف على بيئة العمل وإعداد المشروع', 'بناء صفحة تسجيل الدخول', 'ربط قاعدة البيانات وعمل migrations', 'تطوير لوحة التحكم', 'كتابة اختبارات للنماذج', 'إصلاح أخطاء من مراجعة الكود', 'تحسين واجهة الجوال', 'اجتماع الفريق ومراجعة الأسبوع'];
        foreach ($tasks as $i => $task) {
            Attendance::create(['training_id' => $tr->id, 'date' => now()->subDays(12 - $i)->toDateString(), 'hours' => 6,
                'tasks' => $task, 'status' => $i < 6 ? 'approved' : 'pending']);
        }
        Report::create(['training_id' => $tr->id, 'week' => 1, 'content' => 'تعرفت على فريق العمل وأدوات الشركة، وجهزت بيئة التطوير، وبدأت ببناء صفحة تسجيل الدخول.', 'feedback' => 'بداية ممتازة، ركزي على كتابة كود منظم.', 'grade' => 9]);
        Report::create(['training_id' => $tr->id, 'week' => 2, 'content' => 'أنهيت ربط قاعدة البيانات وبدأت بلوحة التحكم، وتعلمت طريقة مراجعة الكود في الفريق.']);

        Application::create(['opportunity_id' => $ops[2]->id, 'student_id' => $students[1]->id, 'note' => 'أنهيت مساق القرصنة الأخلاقية وحللت مختبرات على TryHackMe.']);
        Application::create(['opportunity_id' => $ops[1]->id, 'student_id' => $students[2]->id]);
        Application::create(['opportunity_id' => $ops[4]->id, 'student_id' => $students[3]->id]);

        Message::create(['sender_id' => $sup1->id, 'receiver_id' => $students[0]->id, 'body' => 'أهلًا ليان، لا تنسي رفع تقرير الأسبوع الثاني قبل الخميس.']);
        Message::create(['sender_id' => $students[0]->id, 'receiver_id' => $sup1->id, 'body' => 'تمام دكتور، رفعته اليوم إن شاء الله.', 'read_at' => now()]);

        Notice::create(['user_id' => $students[0]->id, 'title' => 'تم تأكيد ساعات حضورك', 'body' => 'أكدت الشركة 6 أيام من سجل حضورك.', 'link' => '/student/training']);
        Notice::create(['user_id' => $admin->id, 'title' => 'شركة جديدة بانتظار الاعتماد', 'body' => 'استوديو بكسل', 'link' => '/admin/companies']);
    }
}
