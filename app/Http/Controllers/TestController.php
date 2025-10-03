<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function store(Request $request)
    {
        // التحقق من أن حقل الصورة موجود في الطلب
        $request->validate([
            'image' => 'required',
        ]);

        // الحصول على كل بيانات الطلب
        $input = $request->all();

        // الحصول على ملف الصورة من الطلب
        $image = $request->file('image');

        // الإشارة إلى مستند في قاعدة بيانات Firestore
        $student = app('firebase.firestore')->database()->collection('Images')->document('defT5uT7SDu9K5RFtIdl');

        // مسار التخزين في Firebase
        $firebase_storage_path = 'Images/';

        // الحصول على ID المستند
        $name = $student->id();

        // مسار المجلد المحلي لتخزين الملفات مؤقتًا
        $localfolder = public_path('firebase-temp-uploads') .'/';

        // الحصول على امتداد الملف
        $extension = $image->getClientOriginalExtension();

        // اسم الملف النهائي
        $file = $name. '.' . $extension;

        // نقل الملف إلى المجلد المحلي
        if ($image->move($localfolder, $file)) {
            // رفع الملف إلى Firebase Storage
            $uploadedfile = fopen($localfolder.$file, 'r');
            app('firebase.storage')->getBucket()->upload($uploadedfile, ['name' => $firebase_storage_path . $file]);

            // حذف الملف من المجلد المحلي بعد الرفع
            unlink($localfolder . $file);

            // إعداد رسالة الجلسة لإعلام المستخدم بنجاح الرفع
//            Session::flash('message', 'Succesfully Uploaded');
        }

        // إعادة التوجيه مع البيانات المدخلة
//        return back()->withInput();
    }

}
