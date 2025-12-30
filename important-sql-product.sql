 
        Schema::create('organization_branches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('city_id')
                ->nullable()
                ->constrained('cities')
                ->nullOnDelete()
                ->comment('');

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

        // ----------------------------
        // warehouses table
        // ----------------------------
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('code')->unique()->nullable();

            // الربط بالمؤسسة
            $table->foreignId('organization_id')
                ->constrained()
                ->onDelete('cascade')
                ->comment('المؤسسة المالكة للمخزن');

            // الربط بالفرع
            $table->foreignId('branch_id')
                ->nullable()
                ->constrained('organization_branches')
                ->nullOnDelete()
                ->comment('الفرع الذي يتبع له المخزن');

            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->decimal('latitude', 10, 8)->nullable()->comment('خط العرض');
            $table->decimal('longitude', 11, 8)->nullable()->comment('خط الطول');

            $table->timestamps();
            $table->softDeletes();
        });

        // ----------------------------
        // products table
        // ----------------------------
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_id')
                ->constrained()
                ->onDelete('cascade')
                ->comment('المؤسسة المالكة للمنتج');

            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->comment('تصنيف المنتج');

            $table->foreignId('brand_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->comment('تصنيف المنتج');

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
            $table->string('image')->nullable()->comment('image');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة المنتج');
            $table->json('attributes')->nullable()->comment('خصائص المنتج مثل اللون والحجم // json');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['organization_id', 'category_id', 'status']);
        });

        // ----------------------------
        // stocks table
        // ----------------------------
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->onDelete('cascade')
                ->comment('المنتج المتوفر');

            $table->foreignId('warehouse_id')
                ->constrained()
                ->onDelete('cascade')
                ->comment('المخزن المرتبط');

            $table->integer('quantity')->default(0)->comment('الكمية المتوفرة');
            $table->integer('min_threshold')->default(1)->comment('الحد الأدنى للتنبيه');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['product_id', 'warehouse_id']);
        });

        // ----------------------------
        // institutional_works table
        // ----------------------------
        Schema::create('institutional_works', function (Blueprint $table) {
            $table->id();
            $table->json('title')->nullable(); // {"ar":"","en":""}
            $table->json('description')->nullable(); // {"ar":"","en":""}
            $table->longText('icon')->nullable();

            // Pricing type
            $table->enum('pricing_type', ['free', 'paid', 'subscription'])
                ->default('free')
                ->comment('نوع التسعير: مجاني / مدفوع / اشتراك');

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('institutional_works')
                ->nullOnDelete()
                ->comment('الفئة الأب');

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // ----------------------------
        // branch_institutional_works table
        // ----------------------------
        Schema::create('branch_institutional_works', function (Blueprint $table) {
            $table->id();

            // Foreign key to organization_branches table
            $table->foreignId('organization_branch_id')
                ->constrained('organization_branches')
                ->cascadeOnDelete();

            // Foreign key to institutional_works table
            $table->foreignId('institutional_work_id')
                ->constrained('institutional_works')
                ->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    