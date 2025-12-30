    Schema::create('users', function (Blueprint $table) {
    $table->id();

    // translatable / public
    $table->json('name')->nullable()->comment('اسم المستخدم // {"ar":"","en":""}');
    $table->string('email', 100)->unique()->comment('البريد الإلكتروني');
    $table->string('password')->comment('كلمة المرور');

    // core
    $table->enum('role', ['admin', 'manager', 'employee', 'vendor', 'customer'])->default('customer')->comment('الدور الافتراضي على مستوى النظام');
    $table->string('avatar_url')->nullable()->comment('رابط صورة المستخدم');
    $table->string('phone', 20)->nullable()->comment('رقم الهاتف');
    $table->enum('status', ['active', 'inactive', 'suspended', 'pending'])->default('active')->comment('حالة المستخدم');

    // profile
    $table->string('first_name')->nullable()->comment('الاسم الأول');
    $table->string('last_name')->nullable()->comment('اسم العائلة');
    $table->date('date_of_birth')->nullable()->comment('تاريخ الميلاد');
    $table->enum('gender', ['male', 'female', 'other'])->nullable()->comment('الجنس');
    $table->string('nationality', 50)->nullable()->comment('الجنسية');
    $table->string('national_id', 50)->nullable()->comment('الهوية الوطنية أو السجل المدني');
    $table->string('passport_number', 50)->nullable()->comment('رقم جواز السفر');

    // contact
    $table->string('secondary_email', 100)->nullable()->comment('البريد الإلكتروني الثانوي');
    $table->string('secondary_phone', 20)->nullable()->comment('الهاتف الثانوي');
    $table->string('whatsapp', 20)->nullable()->comment('واتساب');
    $table->string('telegram', 50)->nullable()->comment('تلغرام');
    $table->string('website')->nullable()->comment('الموقع الشخصي');

    // address
    $table->text('address')->nullable()->comment('العنوان الكامل');
    $table->string('city', 100)->nullable()->comment('المدينة');
    $table->string('state', 100)->nullable()->comment('الولاية/المحافظة');
    $table->string('country', 100)->nullable()->comment('البلد');
    $table->string('postal_code', 20)->nullable()->comment('الرمز البريدي');
    $table->decimal('latitude', 10, 8)->nullable()->comment('خط العرض');
    $table->decimal('longitude', 11, 8)->nullable()->comment('خط الطول');

    // business info (for vendors)
    $table->json('company_name')->nullable()->comment('اسم الشركة // {"ar":"","en":""}');
    $table->string('business_license')->nullable()->comment('رخصة العمل / السجل التجاري');
    $table->string('tax_number')->nullable()->comment('الرقم الضريبي');
    $table->json('business_description')->nullable()->comment('وصف العمل // {"ar":"","en":""}');
    $table->string('industry', 100)->nullable()->comment('نوع الصناعة');

    // finance
    $table->decimal('wallet', 12, 2)->default(0)->comment('رصيد المحفظة');
    $table->decimal('credit_limit', 12, 2)->default(0)->comment('الحد الائتماني');
    $table->string('currency', 3)->default('EGP')->comment('العملة الافتراضية');
    $table->string('payment_method')->nullable()->comment('طريقة الدفع المفضلة');
    $table->string('bank_account')->nullable()->comment('رقم الحساب البنكي');
    $table->string('iban')->nullable()->comment('رقم الآيبان');

    // verification / security
    $table->timestamp('email_verified_at')->nullable()->comment('تاريخ تحقق البريد');
    $table->string('email_code', 20)->nullable()->comment('كود تحقق البريد');
    $table->timestamp('phone_verified_at')->nullable()->comment('تاريخ تحقق الهاتف');
    $table->string('phone_code', 20)->nullable()->comment('كود تحقق الهاتف');
    $table->timestamp('identity_verified_at')->nullable()->comment('تاريخ تحقق الهوية');
    $table->enum('kyc_status', ['pending', 'verified', 'rejected'])->default('pending')->comment('حالة KYC');
    $table->text('kyc_notes')->nullable()->comment('ملاحظات KYC');

    // login / activity
    $table->timestamp('last_login')->nullable()->comment('آخر تسجيل دخول');
    $table->string('last_login_ip', 45)->nullable()->comment('آخر IP');
    $table->string('user_agent')->nullable()->comment('معلومات المتصفح');
    $table->integer('login_attempts')->default(0)->comment('محاولات الدخول');
    $table->timestamp('locked_until')->nullable()->comment('مقفل حتى');

    // two-factor
    $table->boolean('two_factor_enabled')->default(false)->comment('تفعيل المصادقة الثنائية');
    $table->text('two_factor_secret')->nullable()->comment('سر المصادقة الثنائية');
    $table->text('two_factor_recovery_codes')->nullable()->comment('أكواد الاسترداد');
    $table->timestamp('two_factor_confirmed_at')->nullable()->comment('تاريخ تأكيد المصادقة الثنائية');

    // preferences / settings
    $table->string('language', 5)->default('ar')->comment('اللغة المفضلة');
    $table->string('timezone', 50)->default('Africa/Cairo')->comment('المنطقة الزمنية');
    $table->enum('theme', ['light', 'dark', 'auto'])->default('light')->comment('سمة الواجهة');
    $table->json('preferences')->nullable()->comment('تفضيلات المستخدم // json');
    $table->json('settings')->nullable()->comment('إعدادات المستخدم // json');

    // notifications & marketing
    $table->boolean('email_notifications')->default(true)->comment('إشعارات البريد');
    $table->boolean('sms_notifications')->default(false)->comment('إشعارات SMS');
    $table->boolean('push_notifications')->default(true)->comment('إشعارات الدفع');
    $table->json('notification_preferences')->nullable()->comment('تفضيلات الإشعارات // json');
    $table->boolean('offers_notifications')->default(true)->comment('إشعارات العروض');
    $table->boolean('blog_notifications')->default(false)->comment('إشعارات المدونة');
    $table->boolean('newsletter')->default(true)->comment('الاشتراك بالنشرة الإخبارية');
    $table->boolean('marketing_consent')->default(false)->comment('موافقة التسويق');
    $table->boolean('data_processing_consent')->default(true)->comment('موافقة معالجة البيانات');

    // legal / privacy
    $table->timestamp('terms_accepted_at')->nullable()->comment('تاريخ قبول الشروط');
    $table->string('terms_version', 10)->nullable()->comment('إصدار الشروط');
    $table->timestamp('privacy_accepted_at')->nullable()->comment('تاريخ قبول سياسة الخصوصية');

    // social login ids
    $table->string('facebook_id')->nullable()->comment('معرف فيسبوك');
    $table->string('google_id')->nullable()->comment('معرف جوجل');
    $table->string('twitter_id')->nullable()->comment('معرف تويتر');
    $table->string('linkedin_id')->nullable()->comment('معرف لينكدإن');
    $table->string('github_id')->nullable()->comment('معرف جيت هاب');

    // subscription / plan
    $table->string('plan_type')->default('free')->comment('نوع الخطة');
    $table->timestamp('plan_expires_at')->nullable()->comment('انتهاء الخطة');
    $table->decimal('monthly_limit', 12, 2)->nullable()->comment('الحد الشهري');
    $table->decimal('used_this_month', 12, 2)->default(0)->comment('المستخدم هذا الشهر');

    // api
    $table->string('api_token', 80)->nullable()->unique()->comment('رمز API');
    $table->integer('api_rate_limit')->default(1000)->comment('حد معدل API');
    $table->timestamp('api_last_used')->nullable()->comment('آخر استخدام API');

    // referrals
    $table->string('referral_code', 20)->nullable()->unique()->comment('كود الإحالة');
    $table->unsignedBigInteger('referred_by')->nullable()->comment('محال بواسطة (user_id)');
    $table->integer('referral_count')->default(0)->comment('عدد الإحالات');
    $table->decimal('referral_earnings', 12, 2)->default(0)->comment('أرباح الإحالات');

    // activity / loyalty
    $table->integer('total_orders')->default(0)->comment('إجمالي الطلبات');
    $table->decimal('total_spent', 14, 2)->default(0)->comment('إجمالي المصروف');
    $table->integer('total_points')->default(0)->comment('إجمالي النقاط');
    $table->timestamp('first_purchase_at')->nullable()->comment('تاريخ أول شراء');
    $table->timestamp('last_purchase_at')->nullable()->comment('تاريخ آخر شراء');

    // seo / meta
    $table->string('slug')->nullable()->unique()->comment('الرابط الصديق');
    $table->text('bio')->nullable()->comment('نبذة شخصية');
    $table->text('meta_description')->nullable()->comment('وصف ميتا');
    $table->string('meta_keywords')->nullable()->comment('الكلمات المفتاحية');

    // audit
    $table->timestamp('last_password_change')->nullable()->comment('آخر تغيير كلمة المرور');
    $table->integer('password_change_count')->default(0)->comment('عدد تغييرات كلمة المرور');
    $table->timestamp('account_deleted_at')->nullable()->comment('تاريخ حذف الحساب');
    $table->string('deletion_reason')->nullable()->comment('سبب الحذف');
    $table->json('audit_log')->nullable()->comment('سجل المراجعة // json');

    // flexible
    $table->json('custom_fields')->nullable()->comment('حقول مخصصة // json');
    $table->json('metadata')->nullable()->comment('بيانات وصفية // json');
    $table->text('notes')->nullable()->comment('ملاحظات');
    $table->string('source', 50)->nullable()->comment('مصدر التسجيل');

    $table->rememberToken();
    $table->timestamps();
    $table->softDeletes();

    // indexes & fks
    $table->foreign('referred_by')->references('id')->on('users')->onDelete('set null');
    $table->index(['status', 'role']);
    $table->index('email_verified_at');
    $table->index('last_login');
    $table->index(['country', 'city']);
    $table->index(['plan_type', 'plan_expires_at']);
    });
    Schema::create('organizations', function (Blueprint $table) {
    $table->id();
    $table->json('name')->comment('اسم المؤسسة أو الشركة // {"ar":"","en":""}');
    $table->json('description')->nullable()->comment('وصف المؤسسة // {"ar":"","en":""}');
    $table->enum('type', ['supplier', 'company', 'agency'])->default('company')->comment('نوع الجهة');
    $table->string('email')->nullable()->comment('البريد الإلكتروني الرسمي');
    $table->string('phone')->nullable()->comment('رقم الهاتف');
    $table->string('address')->nullable()->comment('العنوان العام');
    $table->string('tax_number')->nullable()->comment('الرقم الضريبي');
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->comment('حالة التفعيل');
    $table->unsignedBigInteger('owner_id')->nullable()->comment('مالك المؤسسة (user_id)');
    $table->json('settings')->nullable()->comment('إعدادات المؤسسة // json');

    $table->timestamps();
    $table->softDeletes();

    $table->foreign('owner_id')->references('id')->on('users')->onDelete('set null');
    $table->index('status');

    });
    Schema::create('organization_branches', function (Blueprint $table) {
    $table->id();

    $table->foreignId('organization_id')
    ->constrained()
    ->onDelete('cascade')
    ->comment('المؤسسة التابعة لها');

    $table->json('name')->comment('اسم الفرع // {"ar":"","en":""}');
    $table->json('description')->nullable()->comment('وصف الفرع // {"ar":"","en":""}');

    // بيانات الموقع
    $table->string('address')->nullable()->comment('العنوان التفصيلي');
    $table->string('city', 100)->nullable()->comment('المدينة');
    $table->string('state', 100)->nullable()->comment('المحافظة / الولاية');
    $table->string('country', 100)->nullable()->comment('الدولة');
    $table->string('postal_code', 20)->nullable()->comment('الرمز البريدي');
    $table->decimal('latitude', 10, 8)->nullable()->comment('خط العرض');
    $table->decimal('longitude', 11, 8)->nullable()->comment('خط الطول');

    // بيانات التواصل
    $table->string('phone')->nullable()->comment('رقم الهاتف');
    $table->string('email')->nullable()->comment('البريد الإلكتروني للفرع');
    $table->json('contact_info')->nullable()->comment('معلومات تواصل إضافية // json');

    // الإدارة
    $table->foreignId('manager_id')
    ->nullable()
    ->constrained('users')
    ->nullOnDelete()
    ->comment('مدير الفرع');

    $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة الفرع');
    $table->timestamps();
    $table->softDeletes();

    $table->index(['organization_id', 'city', 'status']);
    });

    Schema::create('supplier_roles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('organization_id')->constrained()->onDelete('cascade')->comment('المؤسسة المالكة للدور');
    $table->string('name')->comment('اسم الدور مثل مدير المشتريات');
    $table->json('name_info')->nullable()->comment('اسم المستخدم // {"ar":"","en":""}');
    $table->string('key')->nullable()->comment('مفتاح فريد اختياري');
    $table->text('description')->nullable()->comment('وصف الدور');
    $table->timestamps();
    $table->softDeletes();
    });


    Schema::create('supplier_permissions', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique()->comment('اسم الصلاحية - فريد على مستوى النظام');
    $table->string('group')->nullable()->comment('مجموعة الصلاحية مثل users, products, orders');
    $table->text('description')->nullable()->comment('وصف الصلاحية');
    $table->timestamps();
    $table->softDeletes();
    });


    Schema::create('supplier_role_permissions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('role_id')->constrained('supplier_roles')->onDelete('cascade')->comment('الدور');
    $table->foreignId('permission_id')->constrained('supplier_permissions')->onDelete('cascade')->comment('الصلاحية');
    $table->timestamps();
    $table->softDeletes();

    $table->unique(['role_id', 'permission_id']);
    });


    Schema::create('brands', function (Blueprint $table) {
    $table->id();
    $table->json('name')->comment('اسم الفئة // {"ar":"","en":""}');
    $table->json('description')->nullable()->comment('وصف الفئة // {"ar":"","en":""}');
    $table->string('image')->nullable()->comment(' image  ');

    $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة الفئة');
    $table->timestamps();
    $table->softDeletes();
    });


    Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->json('name')->comment('اسم الفئة // {"ar":"","en":""}');
    $table->json('description')->nullable()->comment('وصف الفئة // {"ar":"","en":""}');
    $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete()->comment('الفئة الأب');
    $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة الفئة');
    $table->string('image')->nullable()->comment(' image  ');
    $table->timestamps();
    $table->softDeletes();
    });



    Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->foreignId('organization_id')->constrained()->onDelete('cascade')->comment('المؤسسة المالكة للمنتج');
    $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete()->comment('تصنيف المنتج');
    $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete()->comment('تصنيف المنتج');
    $table->foreignId('branch_id')
    ->nullable()
    ->constrained('organization_branches')
    ->nullOnDelete()
    ->comment('الفرع المرتبط بالفاتورة');



    $table->json('name')->comment('اسم المنتج // {"ar":"","en":""}');
    $table->json('description')->nullable()->comment('وصف المنتج // {"ar":"","en":""}');
    $table->decimal('price', 12, 2)->default(0)->comment('سعر المنتج');
    $table->string('sku')->nullable()->comment('كود المنتج (SKU)');
    $table->string('unit')->nullable()->comment('وحدة القياس');
    $table->string('image')->nullable()->comment(' image  ');
    $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة المنتج');
    $table->json('attributes')->nullable()->comment('خصائص المنتج مثل اللون والحجم // json');
    $table->timestamps();
    $table->softDeletes();

    $table->index(['organization_id', 'category_id', 'status']);
    });




    Schema::create('warehouses', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('code')->unique()->nullable();

    // 🔗 الربط بالمؤسسة
    $table->foreignId('organization_id')
    ->constrained()
    ->onDelete('cascade')
    ->comment('المؤسسة المالكة للمخزن');

    // 🔗 الربط بالفرع
    $table->foreignId('branch_id')
    ->nullable()
    ->constrained('organization_branches')
    ->nullOnDelete()
    ->comment('الفرع الذي يتبع له المخزن');

    $table->text('address')->nullable();
    $table->string('phone')->nullable();

    $table->timestamps();
    $table->softDeletes();
    });


    Schema::create('stocks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->onDelete('cascade')->comment('المنتج المتوفر');
    $table->foreignId('warehouse_id')->constrained()->onDelete('cascade')->comment('المخزن المرتبط');
    $table->integer('quantity')->default(0)->comment('الكمية المتوفرة');
    $table->integer('min_threshold')->default(1)->comment('الحد الأدنى للتنبيه');
    $table->timestamps();
    $table->softDeletes();

    $table->unique(['product_id', 'warehouse_id']);
    });




    Schema::create('stock_movements', function (Blueprint $table) {
    $table->id();
    $table->foreignId('stock_id')->constrained()->onDelete('cascade')->comment('العنصر في المخزون');
    $table->enum('type', ['in', 'out', 'transfer', 'adjustment'])->comment('نوع الحركة');
    $table->integer('quantity')->comment('الكمية المحركة');
    $table->json('details')->nullable()->comment('تفاصيل إضافية // json');
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->comment('المستخدم الذي نفذ العملية');
    $table->timestamps();
    });



    Schema::create('warehouse_transfers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->onDelete('cascade')->comment('المنتج المنقول');
    $table->foreignId('from_warehouse_id')->constrained('warehouses')->onDelete('cascade')->comment('من المخزن');
    $table->foreignId('to_warehouse_id')->constrained('warehouses')->onDelete('cascade')->comment('إلى المخزن');
    $table->integer('quantity')->comment('الكمية المنقولة');
    $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending')->comment('حالة النقل');
    $table->timestamps();
    });


    Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('client_id')->constrained('users')->onDelete('cascade')->comment('العميل الذي قام بالطلب');
    $table->foreignId('supplier_id')->constrained('organizations')->onDelete('cascade')->comment('المورد المنفذ');
    $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete()->comment('الشركة التابعة للعميل (اختياري)');
    $table->enum('status', ['pending', 'processing', 'partial', 'completed', 'cancelled'])->default('pending')->comment('حالة الطلب');
    $table->json('delivery_address')->nullable()->comment('عنوان التسليم // json');
    $table->decimal('total', 14, 2)->default(0)->comment('إجمالي المبلغ');
    $table->string('currency', 10)->default('EGP')->comment('عملة الدفع');
    $table->json('taxes')->nullable()->comment('تفاصيل الضرائب // json');
    $table->json('discounts')->nullable()->comment('تفاصيل الخصومات // json');
    $table->text('notes')->nullable()->comment('ملاحظات على الطلب');
    $table->timestamps();
    $table->softDeletes();


    $table->string('order_number')->unique();

    // 🔗 إضافة الفرع الذي صدر منه الطلب
    $table->foreignId('branch_id')
    ->nullable()
    ->constrained('organization_branches')
    ->nullOnDelete()
    ->comment('الفرع الذي تم منه تنفيذ الطلب');


    $table->index(['client_id', 'supplier_id', 'status']);

    });


    Schema::create('order_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->onDelete('cascade')->comment('الطلب');
    $table->foreignId('product_id')->constrained()->onDelete('cascade')->comment('المنتج');
    $table->integer('quantity')->default(1)->comment('الكمية المطلوبة');
    $table->decimal('price', 12, 2)->comment('سعر الوحدة وقت الطلب');
    $table->decimal('subtotal', 14, 2)->comment('الإجمالي الفرعي');
    $table->json('meta')->nullable()->comment('بيانات إضافية للعنصر // json');
    $table->timestamps();
    $table->softDeletes();
    });


    Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->onDelete('cascade')->comment('الطلب المرتبط');
    $table->string('invoice_number')->unique()->comment('رقم الفاتورة');
    $table->enum('status', ['unpaid', 'partial', 'paid'])->default('unpaid')->comment('حالة الفاتورة');
    $table->decimal('amount', 14, 2)->comment('المبلغ الكلي للفاتورة');
    $table->decimal('paid_amount', 14, 2)->default(0)->comment('المبلغ المدفوع');
    $table->date('due_date')->nullable()->comment('تاريخ الاستحقاق');
    $table->json('details')->nullable()->comment('تفاصيل الفاتورة // json');
    $table->timestamps();
    $table->softDeletes();
    $table->foreignId('organization_id')->constrained()->onDelete('cascade');

    // 🔗 ربط الفاتورة بالفرع
    $table->foreignId('branch_id')
    ->nullable()
    ->constrained('organization_branches')
    ->nullOnDelete()
    ->comment('الفرع الذي أصدر الفاتورة');

    $table->index('invoice_number');
    });


    Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('invoice_id')->constrained()->onDelete('cascade')->comment('الفاتورة المرتبطة');
    $table->decimal('amount', 14, 2)->comment('المبلغ المدفوع');
    $table->string('method')->comment('طريقة الدفع (نقدي/تحويل/إلكتروني)');
    $table->string('transaction_id')->nullable()->comment('معرف العملية / المرجع البنكي');
    $table->enum('status', ['pending', 'completed', 'failed'])->default('completed')->comment('حالة الدفع');
    $table->json('meta')->nullable()->comment('معلومات إضافية عن الدفع // json');
    $table->timestamps();
    $table->softDeletes();
    });

    Schema::create('documents', function (Blueprint $table) {
    $table->id();
    $table->foreignId('organization_id')->constrained()->onDelete('cascade')->comment('المؤسسة المالكة للمستند');
    $table->string('type')->comment('نوع المستند مثل سجل تجاري / بطاقة ضريبية');
    $table->string('file_path')->comment('مسار الملف المخزن');
    $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending')->comment('حالة المراجعة');
    $table->json('meta')->nullable()->comment('معلومات إضافية // json');
    $table->timestamps();
    $table->softDeletes();
    });

    Schema::create('job_categories', function (Blueprint $table) {
    $table->id();
    $table->json('name')->comment('اسم القسم {"ar": "تسويق", "en": "Marketing"}');
    $table->json('description')->nullable()->comment('وصف القسم {"ar": "", "en": ""}');
    $table->string('slug')->nullable()->unique()->comment('رابط فريد للقسم');
    $table->timestamps();
    $table->softDeletes();
    });


    Schema::create('job_offers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('job_category_id')->constrained()->onDelete('cascade')->comment('القسم الوظيفي');
    $table->json('title')->comment('عنوان الوظيفة {"ar": "مصمم جرافيك", "en": "Graphic Designer"}');
    $table->json('description')->nullable()->comment('وصف الوظيفة الكامل {"ar": "", "en": ""}');
    $table->json('requirements')->nullable()->comment('متطلبات الوظيفة {"ar": [], "en": []}');
    $table->json('location')->nullable()->comment('موقع الوظيفة {"ar": "القاهرة", "en": "Cairo"}');
    $table->enum('type', ['full_time', 'part_time', 'remote', 'contract'])->default('full_time')->comment('نوع العمل');
    $table->decimal('salary_min', 10, 2)->nullable()->comment('الحد الأدنى للراتب');
    $table->decimal('salary_max', 10, 2)->nullable()->comment('الحد الأقصى للراتب');
    $table->date('deadline')->nullable()->comment('آخر موعد للتقديم');
    $table->boolean('is_active')->default(true)->comment('هل الوظيفة نشطة؟');


    $table->foreignId('organization_id')->constrained()->onDelete('cascade');
    $table->foreignId('branch_id')
    ->nullable()
    ->constrained('organization_branches')
    ->nullOnDelete()
    ->comment('الفرع المرتبط بالفاتورة');
    $table->timestamps();
    $table->softDeletes();
    });
    Schema::create('job_categories', function (Blueprint $table) {
    $table->id();
    $table->json('name')->comment('اسم القسم {"ar": "تسويق", "en": "Marketing"}');
    $table->json('description')->nullable()->comment('وصف القسم {"ar": "", "en": ""}');
    $table->string('slug')->nullable()->unique()->comment('رابط فريد للقسم');
    $table->timestamps();
    $table->softDeletes();
    });
    Schema::create('job_offers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('job_category_id')->constrained()->onDelete('cascade')->comment('القسم الوظيفي');
    $table->json('title')->comment('عنوان الوظيفة {"ar": "مصمم جرافيك", "en": "Graphic Designer"}');
    $table->json('description')->nullable()->comment('وصف الوظيفة الكامل {"ar": "", "en": ""}');
    $table->json('requirements')->nullable()->comment('متطلبات الوظيفة {"ar": [], "en": []}');
    $table->json('location')->nullable()->comment('موقع الوظيفة {"ar": "القاهرة", "en": "Cairo"}');
    $table->enum('type', ['full_time', 'part_time', 'remote', 'contract'])->default('full_time')->comment('نوع العمل');
    $table->decimal('salary_min', 10, 2)->nullable()->comment('الحد الأدنى للراتب');
    $table->decimal('salary_max', 10, 2)->nullable()->comment('الحد الأقصى للراتب');
    $table->date('deadline')->nullable()->comment('آخر موعد للتقديم');
    $table->boolean('is_active')->default(true)->comment('هل الوظيفة نشطة؟');
    $table->foreignId('organization_id')->constrained()->onDelete('cascade');
    $table->foreignId('branch_id')
    ->nullable()
    ->constrained('organization_branches')
    ->nullOnDelete()
    ->comment('الفرع المرتبط بالفاتورة');
    $table->timestamps();
    $table->softDeletes();
    });
    Schema::create('organization_users', function (Blueprint $table) {
    $table->id();
    $table->foreignId('organization_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('branch_id')->nullable()->constrained('organization_branches')->nullOnDelete();
    $table->foreignId('supplier_role_id')->nullable()->constrained('supplier_roles')->nullOnDelete();
    $table->enum('status', ['active', 'inactive', 'pending'])->default('active')->comment('حالة العضوية');
    $table->timestamps();
    $table->unique(['organization_id', 'user_id']);
    });


    Schema::create('highlight_sections', function (Blueprint $table) {
    $table->id();
    $table->string('key')->unique();
    $table->json('title');// {"ar":"","en":""}
    $table->json('subtitle')->nullable();// {"ar":"","en":""}
    $table->json('description')->nullable();// {"ar":"","en":""}
    $table->enum('type', ['hero','testimonials', 'stats', 'features','about-us','other'])->default('other');
    $table->integer('order')->default(0);
    $table->boolean('status')->default(true);


    $table->json('meta_title')->nullable(); 
    $table->json('meta_description')->nullable(); 
    $table->json('meta_keywords')->nullable(); 


    $table->softDeletes();
    $table->timestamps();
    });
    Schema::create('highlight_section_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('section_id')->constrained('highlight_sections')->onDelete('cascade');
    $table->json('title');// {"ar":"","en":""}
    $table->json('subtitle')->nullable();// {"ar":"","en":""}
    $table->json('description')->nullable();// {"ar":"","en":""}
    $table->longText('icon')->nullable();
    $table->string('image')->nullable();
    $table->string('value', 50)->nullable();
    $table->string('unit', 100)->nullable();
    $table->string('link')->nullable();           // 🔗 optional link
    $table->boolean('is_active')->default(true);  // 👁 visibility control
    $table->json('meta')->nullable();  // {"ar":"","en":""}           // 🧠 flexible data
    $table->integer('order')->default(0);


    $table->enum('position', [
    'left',
    'center',
    'right',
    'top',
    'bottom',
    'other',

    ])->default('other');


    $table->softDeletes();
    $table->timestamps();
    });




    Schema::create('privacy_policies', function (Blueprint $table) {
    $table->id();

    $table->enum('type', [
    'privacy-policy',         // سياسة الخصوصية
    'terms-and-conditions',   // الشروط والأحكام
    'refund-policy',          // سياسة الاسترجاع / الاسترداد
    'shipping-policy',        // سياسة الشحن
    'cancellation-policy',    // سياسة الإلغاء
    'cookies-policy',         // سياسة ملفات الارتباط (كوكيز)
    'payment-policy',         // سياسة الدفع
    'faq',                    // الأسئلة الشائعة
    'about-us',               // من نحن
    'contact-info',           // معلومات التواصل
    'other',                  // أخرى (نصوص مخصصة)
    ])->default("other");


    $table->json('title')->nullable();    // {"ar":"","en":""}
    $table->json('content')->nullable();  // {"ar":"","en":""}

    $table->boolean('is_active')->default(true);
    $table->timestamp('published_at')->nullable();


    $table->timestamps();
    $table->softDeletes(); // هذا اختياري لكنه مهم جدًا
    });


    Schema::create('visitors', function (Blueprint $table) {
    $table->id();

    $table->string('ip_address')->nullable();          // 105.103.22.88
    $table->string('user_agent')->nullable();          // Browser + Device
    $table->string('browser')->nullable();             // Chrome, Safari, Firefox...
    $table->string('device')->nullable();              // Desktop, Mobile, Tablet
    $table->string('os')->nullable();                  // Windows, macOS, Android...

    $table->string('country')->nullable();             // Egypt, Saudi Arabia...
    $table->string('city')->nullable();                // Cairo, Riyadh...
    $table->string('language')->nullable();            // ar, en, fr...

    $table->string('page')->nullable();                // /about, /courses/12
    $table->string('referrer')->nullable();            // من أين أتى؟ Google, Facebook, Direct

    $table->boolean('is_bot')->default(false);         // Google Bot, Bing Bot, etc.

    $table->timestamps();
    });

    Schema::create('translations', function (Blueprint $table) {
    $table->id(); // العمود الأساسي للمفتاح الرئيسي (الذي يتم توليده تلقائيًا)
    $table->string('key');  // مفتاح الترجمة (مثل: 'welcome')
    $table->string('locale');  // رمز اللغة (مثل: 'en' للإنجليزية)
    $table->text('value');  // القيمة المترجمة (النص المترجم)
    $table->softDeletes(); // يسمح بالحذف غير الفعلي للسجلات (يمكن استرجاعها لاحقًا)
    $table->timestamps(); // يحتوي على أعمدة created_at و updated_at لتخزين أوقات الإنشاء والتحديث

    });


    Schema::create('payment_integrations', function (Blueprint $table) {
    $table->id(); // رقم تعريفي فريد للتكامل

    // معلومات عامة عن بوابة الدفع
    $table->string('name'); // اسم بوابة الدفع (مثلاً: Paymob, Stripe)
    $table->string('slug')->unique(); // الاسم المختصر أو الكود (مثل: paymob)
    $table->string('provider')->nullable(); // اسم مزود الخدمة (اختياري)
    $table->text('description')->nullable(); // وصف مختصر عن التكامل

    // بيانات الربط (API Credentials)
    $table->string('public_key')->nullable(); // المفتاح العام
    $table->string('secret_key')->nullable(); // المفتاح السري
    $table->string('merchant_id')->nullable(); // رقم التاجر
    $table->string('integration_id')->nullable(); // رقم التكامل Integration ID
    $table->string('api_username')->nullable(); // اسم مستخدم الـ API
    $table->string('api_password')->nullable(); // كلمة مرور الـ API
    $table->string('access_token')->nullable(); // رمز الدخول Access Token
    $table->string('refresh_token')->nullable(); // رمز التجديد Refresh Token

    // روابط الاتصال بالخدمة
    $table->string('base_url')->nullable(); // الرابط الأساسي لنقطة الاتصال
    $table->string('callback_url')->nullable(); // رابط العودة بعد الدفع
    $table->string('webhook_url')->nullable(); // رابط استقبال الإشعارات من بوابة الدفع
    $table->string('success_url')->nullable(); // رابط التحويل عند نجاح الدفع
    $table->string('fail_url')->nullable(); // رابط التحويل عند فشل الدفع

    // حالة التشغيل
    $table->boolean('is_active')->default(true); // هل التكامل مفعّل؟
    $table->boolean('test_mode')->default(false); // هل في الوضع التجريبي؟
    $table->enum('environment', ['sandbox', 'production'])->default('sandbox'); // نوع البيئة

    // 🔹 معلومات التحويل البنكي (Bank Transfer Info)
    $table->string('bank_name')->nullable(); // اسم البنك
    $table->string('account_name')->nullable(); // اسم صاحب الحساب
    $table->string('account_number')->nullable(); // رقم الحساب البنكي
    $table->string('iban')->nullable(); // رقم الـ IBAN الدولي
    $table->string('swift_code')->nullable(); // كود السويفت
    $table->string('branch_name')->nullable(); // اسم الفرع
    $table->string('bank_address')->nullable(); // عنوان البنك
    $table->text('instructions_user')->nullable(); // تعليمات مخصصة للمستخدم بعد التحويل

    // إعدادات إضافية مرنة
    $table->json('config')->nullable(); // إعدادات إضافية مثل timeout, headers...
    $table->json('currencies')->nullable(); // العملات المدعومة
    $table->json('countries')->nullable(); // الدول المدعومة

    // الرسوم والحدود المالية
    $table->decimal('transaction_fee', 8, 2)->default(0); // قيمة الرسوم
    $table->enum('fee_type', ['fixed', 'percent', 'none'])->default('none'); // نوع الرسوم
    $table->decimal('min_amount', 10, 2)->nullable(); // الحد الأدنى للمبلغ
    $table->decimal('max_amount', 10, 2)->nullable(); // الحد الأقصى للمبلغ

    $table->string('phone_number')->nullable(); //    
    $table->string('username')->nullable(); //    
    $table->text('notes')->nullable(); //  notes

    // الشكل والمظهر
    $table->string('logo')->nullable(); // شعار بوابة الدفع
    $table->string('icon')->nullable(); // أيقونة صغيرة
    $table->text('instructions')->nullable(); // تعليمات الدفع للمستخدم


    // المستخدم الذي أنشأ أو عدّل التكامل
    $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); // أنشأه المستخدم
    $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete(); // عدّله المستخدم

    // الحذف اللين والتواريخ
    $table->softDeletes(); // حذف لين (لا يحذف السجل نهائياً)
    $table->timestamps(); // created_at و updated_at

    // فهارس إضافية
    $table->index(['is_active', 'test_mode']); // لتحسين سرعة البحث
    });



    Schema::create('payment_histories', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
    $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
    $table->foreignId('payment_integration_id')->nullable()->constrained('payment_integrations')->nullOnDelete();
    $table->decimal('amount', 10, 2)->default(0);
    $table->string('method')->nullable();
    $table->string('status')->default('pending');
    $table->string('transaction_id')->nullable();
    $table->string('reference_number')->nullable();
    $table->text('notes')->nullable();
    $table->text('transaction_reference')->nullable();
    // transaction_reference
    $table->timestamp('paid_at')->nullable();


    $table->softDeletes(); // حذف لين (لا يحذف السجل نهائياً)
    $table->timestamps(); // created_at و updated_at
    });

    Schema::create('offers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('organization_id')->constrained()->onDelete('cascade')->comment('المؤسسة المالكة للعرض');
    $table->foreignId('branch_id')->nullable()->constrained('organization_branches')->nullOnDelete()->comment('الفرع الذي يتبع له العرض');


    $table->json('title')->comment('عنوان العرض {"ar": "", "en": ""}');
    $table->json('description')->nullable()->comment('وصف العرض {"ar": "", "en": ""}');
    $table->decimal('discount_percentage', 5, 2)->nullable()->comment('نسبة الخصم');
    $table->decimal('discount_amount', 12, 2)->nullable()->comment('قيمة الخصم الثابت');
    $table->decimal('min_order_amount', 12, 2)->nullable()->comment('الحد الأدنى للطلب للاستفادة من العرض');
    $table->date('start_date')->nullable()->comment('تاريخ بدء العرض');
    $table->date('end_date')->nullable()->comment('تاريخ انتهاء العرض');
    $table->enum('status', ['active', 'inactive', 'expired', 'draft'])->default('draft')->comment('حالة العرض');
    $table->string('image')->nullable()->comment('صورة العرض');
    $table->json('meta')->nullable()->comment('معلومات إضافية // json');
    $table->timestamps();
    $table->softDeletes();

    $table->index(['organization_id', 'status', 'start_date', 'end_date']);
    });
    Schema::create('offer_products', function (Blueprint $table) {
    $table->id();
    $table->foreignId('offer_id')->constrained()->onDelete('cascade');
    $table->foreignId('product_id')->constrained()->onDelete('cascade');
    $table->decimal('custom_discount_percentage', 5, 2)->nullable()->comment('نسبة خصم مخصصة لهذا المنتج في العرض');
    $table->decimal('custom_discount_amount', 12, 2)->nullable()->comment('قيمة خصم ثابتة مخصصة للمنتج');
    $table->timestamps();
    $table->softDeletes();
    $table->unique(['offer_id', 'product_id']); // prevent duplicates
    });


    Schema::create('full_settings', function (Blueprint $table) {
    $table->id(); // Unique ID

    /*
    |--------------------------------------------------------------------------
    | Branding & Logos
    |--------------------------------------------------------------------------
    */
    $table->string('favicon')->nullable(); 
    $table->string('logo')->nullable(); 
    $table->string('home_logo')->nullable(); 
    $table->string('dark_logo')->nullable(); // Logo for dark mode
    $table->string('mobile_logo')->nullable(); // Mobile version logo

    /*
    |--------------------------------------------------------------------------
    | Contact Information
    |--------------------------------------------------------------------------
    */
    $table->string('contact_email')->nullable(); 
    $table->string('support_email')->nullable(); 
    $table->string('sales_email')->nullable(); 
    $table->string('phone_number')->nullable(); 
    $table->string('second_phone_number')->nullable(); 
    $table->string('whatsapp')->nullable(); 
    $table->string('second_whatsapp')->nullable(); 
    $table->string('address')->nullable(); // Headquarters address
    $table->json('branch_addresses')->nullable(); // For multiple branches

    /*
    |--------------------------------------------------------------------------
    | Banking & Payments
    |--------------------------------------------------------------------------
    */
    $table->string('bank_name')->nullable(); 
    $table->string('bank_account')->nullable(); 
    $table->string('iban')->nullable(); 
    $table->string('swift_code')->nullable(); 
    $table->string('payment_email')->nullable(); 
    $table->string('paypal_client_id')->nullable();
    $table->string('paypal_secret')->nullable();
    $table->string('stripe_public_key')->nullable();
    $table->string('stripe_secret_key')->nullable();

    /*
    |--------------------------------------------------------------------------
    | Social Media Links
    |--------------------------------------------------------------------------
    */
    $table->text('facebook_url')->nullable();
    $table->text('twitter_url')->nullable();
    $table->text('instagram_url')->nullable();
    $table->text('linkedin_url')->nullable();
    $table->text('youtube_url')->nullable();
    $table->text('tiktok_url')->nullable();
    $table->text('snapchat_url')->nullable();
    $table->text('whatsapp_url')->nullable();
    $table->text('telegram_url')->nullable();
    $table->text('pinterest_url')->nullable();
    $table->text('reddit_url')->nullable();
    $table->text('github_url')->nullable();
    $table->text('behance_url')->nullable();
    $table->text('dribbble_url')->nullable();

    /*
    |--------------------------------------------------------------------------
    | SEO & Meta
    |--------------------------------------------------------------------------
    */
    $table->json('site_name')->nullable(); // {"en":"Zencore","ar":"زينكور"}
    $table->json('meta_title')->nullable(); 
    $table->json('meta_description')->nullable(); 
    $table->json('meta_keywords')->nullable(); 
    $table->string('meta_image')->nullable(); // OG image
    $table->string('google_site_verification')->nullable(); 
    $table->string('bing_site_verification')->nullable(); 

    /*
    |--------------------------------------------------------------------------
    | Analytics & Tracking
    |--------------------------------------------------------------------------
    */
    $table->string('google_analytics_id')->nullable(); 
    $table->string('facebook_pixel_id')->nullable(); 
    $table->string('tiktok_pixel_id')->nullable(); 
    $table->text('custom_header_scripts')->nullable(); // For meta/pixel/scripts
    $table->text('custom_footer_scripts')->nullable();

    /*
    |--------------------------------------------------------------------------
    | Business Information
    |--------------------------------------------------------------------------
    */
    $table->json('business_hours')->nullable(); 
    $table->integer('vat')->default(0); 
    $table->integer('charge')->default(0); 
    $table->bigInteger('revenue_account_id')->default(0); 
    $table->bigInteger('tax_id')->default(0); 
    $table->string('currency')->default('EGP'); 
    $table->json('supported_currencies')->nullable(); 

    /*
    |--------------------------------------------------------------------------
    | Localization
    |--------------------------------------------------------------------------
    */
    $table->json('available_languages')->nullable(); // ["en","ar","fr"]
    $table->string('default_language')->default('en'); 
    $table->string('timezone')->default('Africa/Cairo'); 

    /*
    |--------------------------------------------------------------------------
    | UI & Theme Settings
    |--------------------------------------------------------------------------
    */
    $table->string('theme_color')->default('#0d6efd'); 
    $table->string('secondary_color')->nullable(); 
    $table->boolean('dark_mode_enabled')->default(false); 
    $table->json('homepage_layout')->nullable(); // Flexible homepage structure

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */
    $table->string('smtp_host')->nullable();
    $table->string('smtp_port')->nullable();
    $table->string('smtp_username')->nullable();
    $table->string('smtp_password')->nullable();
    $table->string('smtp_encryption')->nullable(); 
    $table->string('from_email')->nullable();
    $table->string('from_name')->nullable();

    $table->string('sms_gateway')->nullable(); 
    $table->string('sms_api_key')->nullable(); 
    $table->string('sms_sender_id')->nullable(); 

    /*
    |--------------------------------------------------------------------------
    | Other Settings
    |--------------------------------------------------------------------------
    */
    $table->text('link')->nullable(); 
    $table->boolean('maintenance_mode')->default(false); 
    $table->text('maintenance_message')->nullable();
    $table->boolean('enable_cookie_consent')->default(true); 
    $table->json('custom_fields')->nullable(); // Flexible extra settings

    /*
    |--------------------------------------------------------------------------
    | Record Management
    |--------------------------------------------------------------------------
    */
    $table->softDeletes(); 
    $table->timestamps(); 
    });

    Schema::create('wallet_transactions', function (Blueprint $table) {
    $table->enum('info', ['wallet', 'card', 'other','bank'])->default('wallet');
    $table->id();
    $table->enum('status', ['approved', 'pending', 'cancelled'])->default('pending');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->decimal('amount', 10, 2); // + for deposit, - for deduction
    $table->enum('type', [
    'deposit',       // User adds money (manual or payment gateway)
    'withdrawal',    // User takes money out (cash out / bank transfer)
    'purchase',      // Buying a course/product
    'refund',        // Money refunded back to user
    'bonus',         // Promotional bonus or gift
    'penalty',       // Deduction for violation or fee
    'transfer_in',   // Received from another user
    'transfer_out',  // Sent to another user
    'adjustment',    // Admin manual adjustment
    'other',     
    ])->default('other');
    $table->string('description')->nullable();
    $table->softDeletes();
    $table->timestamps();
    });