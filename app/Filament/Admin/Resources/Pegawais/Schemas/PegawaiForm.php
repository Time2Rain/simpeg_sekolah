<?php

namespace App\Filament\Admin\Resources\Pegawais\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class PegawaiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Tabs')
                ->tabs([
                    // TAB 1: DATA PRIBADI
                    Tabs\Tab::make('Data Pribadi')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Section::make('Akun User')
                                ->columns(1)
                                ->schema([
                                    Select::make('user_id')
                                        ->label('Pilih User Account')
                                        ->required()
                                        ->relationship(
                                            name: 'user',
                                            titleAttribute: 'name',
                                            modifyQueryUsing: fn ($query) => $query
                                                ->whereDoesntHave('pegawai')
                                                ->orderBy('name')
                                        )
                                        ->getOptionLabelFromRecordUsing(fn ($record) => 
                                            $record->name . ' (' . $record->email . ')'
                                        )
                                        ->searchable(['name', 'email'])
                                        ->preload()
                                        ->createOptionForm([
                                            TextInput::make('name')
                                                ->label('Nama')
                                                ->required()
                                                ->maxLength(255),
                                            TextInput::make('email')
                                                ->label('Email')
                                                ->email()
                                                ->required()
                                                ->unique('users', 'email')
                                                ->maxLength(255),
                                            TextInput::make('password')
                                                ->label('Password')
                                                ->password()
                                                ->required()
                                                ->minLength(8)
                                                ->dehydrateStateUsing(fn ($state) => bcrypt($state)),
                                            Select::make('roles')
                                                ->label('Role')
                                                ->relationship('roles', 'name')
                                                ->default('guru')
                                                ->required()
                                                ->native(false),
                                        ])
                                        ->helperText('Pilih user yang akan dijadikan pegawai. User harus sudah ada atau buat baru.')
                                        ->columnSpanFull()
                                        ->hiddenOn('edit')
                                        ->disabled(fn ($context) => $context === 'edit'),
                                ])
                                ->visibleOn('create'),

                            Section::make('Identitas')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('nik')
                                        ->label('NIK')
                                        ->required()
                                        ->length(16)
                                        ->regex('/^\d{16}$/')
                                        ->validationMessages([
                                            'regex' => 'NIK harus 16 digit angka.',
                                            'length' => 'NIK harus tepat 16 digit.',
                                        ])
                                        ->inputMode('numeric')
                                        ->unique(ignoreRecord: true)
                                        ->helperText('16 digit angka'),
                                    
                                    TextInput::make('nuptk')
                                        ->label('NUPTK')
                                        ->length(16)
                                        ->regex('/^\d{16}$/')
                                        ->validationMessages([
                                            'regex' => 'NUPTK harus 16 digit angka.',
                                            'length' => 'NUPTK harus tepat 16 digit.',
                                        ])
                                        ->inputMode('numeric')
                                        ->unique(ignoreRecord: true)
                                        ->helperText('16 digit angka (opsional)'),
                                    
                                    TextInput::make('nip')
                                        ->label('NIP')
                                        ->length(18)
                                        ->regex('/^\d{18}$/')
                                        ->validationMessages([
                                            'regex' => 'NIP harus 18 digit angka.',
                                            'length' => 'NIP harus tepat 18 digit.',
                                        ])
                                        ->inputMode('numeric')
                                        ->unique(ignoreRecord: true)
                                        ->helperText('18 digit angka (wajib untuk PNS/PPPK)')
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Nama')
                                ->columns(3)
                                ->schema([
                                    TextInput::make('gelar_depan')
                                        ->label('Gelar Depan')
                                        ->maxLength(50)
                                        ->placeholder('Dr., Prof., dll'),
                                    
                                    TextInput::make('nama_lengkap')
                                        ->label('Nama Lengkap')
                                        ->required()
                                        ->maxLength(255)
                                        ->helperText('Tanpa gelar'),
                                    
                                    TextInput::make('gelar_belakang')
                                        ->label('Gelar Belakang')
                                        ->maxLength(50)
                                        ->placeholder('S.Pd., M.Pd., dll'),
                                ]),

                            Section::make('Kelahiran')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('tempat_lahir')
                                        ->label('Tempat Lahir')
                                        ->required()
                                        ->maxLength(255),
                                    
                                    DatePicker::make('tanggal_lahir')
                                        ->label('Tanggal Lahir')
                                        ->required()
                                        ->maxDate(now())
                                        ->displayFormat('d/m/Y')
                                        ->native(false)
                                        ->helperText('Tidak boleh di masa depan'),
                                ]),

                            Section::make('Data Pribadi')
                                ->columns(2)
                                ->schema([
                                    Radio::make('jenis_kelamin')
                                        ->label('Jenis Kelamin')
                                        ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                                        ->inline()
                                        ->required(),
                                    
                                    Select::make('agama')
                                        ->label('Agama')
                                        ->options([
                                            'Islam' => 'Islam',
                                            'Kristen' => 'Kristen',
                                            'Katolik' => 'Katolik',
                                            'Hindu' => 'Hindu',
                                            'Buddha' => 'Buddha',
                                            'Konghucu' => 'Konghucu',
                                        ])
                                        ->required()
                                        ->native(false),
                                ]),

                            Section::make('Alamat dan Kontak')
                                ->columns(2)
                                ->schema([
                                    Textarea::make('alamat')
                                        ->label('Alamat Lengkap')
                                        ->required()
                                        ->rows(3)
                                        ->columnSpanFull()
                                        ->helperText('Jalan, RT/RW, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos'),
                                    
                                    TextInput::make('no_hp')
                                        ->label('No. HP')
                                        ->tel()
                                        ->required()
                                        ->regex('/^(\+62|62|0)8[1-9][0-9]{6,11}$/')
                                        ->validationMessages([
                                            'regex' => 'Format nomor HP tidak valid. Contoh: 081234567890',
                                        ])
                                        ->helperText('Format: 081234567890'),
                                    
                                    TextInput::make('email')
                                        ->label('Email')
                                        ->email()
                                        ->required()
                                        ->unique(ignoreRecord: true)
                                        ->helperText('Digunakan untuk login Panel Guru'),
                                ]),

                            Section::make('Foto dan Status')
                                ->columns(2)
                                ->schema([
                                    FileUpload::make('foto')
                                        ->label('Foto Pegawai')
                                        ->image()
                                        ->imageEditor()
                                        ->disk('public')
                                        ->directory('pegawai/foto')
                                        ->maxSize(config('simpeg.max_file_size.foto_pegawai', 1024))
                                        ->helperText('Maksimal ' . (config('simpeg.max_file_size.foto_pegawai', 1024) / 1024) . ' MB')
                                        ->columnSpanFull(),
                                    
                                    Select::make('status_aktif')
                                        ->label('Status Aktif')
                                        ->options([
                                            'aktif' => 'Aktif',
                                            'mutasi_keluar' => 'Mutasi Keluar',
                                            'pensiun' => 'Pensiun',
                                        ])
                                        ->default('aktif')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->helperText('⚠️ Status diubah otomatis lewat transaksi Mutasi atau Pensiun')
                                        ->visibleOn(['edit', 'view']),
                                ]),
                        ]),

                    // TAB 2: RIWAYAT PENDIDIKAN
                    Tabs\Tab::make('Riwayat Pendidikan')
                        ->icon('heroicon-o-academic-cap')
                        ->schema([
                            Section::make('Riwayat Pendidikan')
                                ->description('Tambahkan riwayat pendidikan dari jenjang terendah ke tertinggi')
                                ->schema([
                                    Repeater::make('riwayatPendidikan')
                                        ->relationship()
                                        ->label('')
                                        ->schema([
                                            Select::make('jenjang')
                                                ->label('Jenjang')
                                                ->options([
                                                    'SD' => 'SD',
                                                    'SMP' => 'SMP',
                                                    'SMA/SMK' => 'SMA/SMK',
                                                    'D1' => 'D1',
                                                    'D2' => 'D2',
                                                    'D3' => 'D3',
                                                    'D4' => 'D4',
                                                    'S1' => 'S1',
                                                    'S2' => 'S2',
                                                    'S3' => 'S3',
                                                ])
                                                ->required()
                                                ->native(false)
                                                ->columnSpan(1),
                                            
                                            TextInput::make('institusi')
                                                ->label('Nama Institusi/Sekolah')
                                                ->required()
                                                ->maxLength(255)
                                                ->columnSpan(2),
                                            
                                            TextInput::make('jurusan')
                                                ->label('Jurusan/Program Studi')
                                                ->maxLength(255)
                                                ->columnSpan(2)
                                                ->helperText('Opsional untuk SD/SMP'),
                                            
                                            TextInput::make('tahun_masuk')
                                                ->label('Tahun Masuk')
                                                ->numeric()
                                                ->minValue(1950)
                                                ->maxValue(now()->year)
                                                ->length(4)
                                                ->columnSpan(1),
                                            
                                            TextInput::make('tahun_lulus')
                                                ->label('Tahun Lulus')
                                                ->numeric()
                                                ->minValue(1950)
                                                ->maxValue(now()->year + 10)
                                                ->length(4)
                                                ->columnSpan(1),
                                            
                                            TextInput::make('nomor_ijazah')
                                                ->label('Nomor Ijazah')
                                                ->maxLength(255)
                                                ->columnSpan(2),
                                            
                                            FileUpload::make('file_ijazah')
                                                ->label('File Ijazah')
                                                ->disk('private')
                                                ->directory('pegawai/ijazah')
                                                ->acceptedFileTypes(['application/pdf', 'image/*'])
                                                ->maxSize(config('simpeg.max_file_size.dokumen', 2048))
                                                ->helperText('PDF atau gambar, maks ' . (config('simpeg.max_file_size.dokumen', 2048) / 1024) . ' MB')
                                                ->columnSpan(2),
                                        ])
                                        ->columns(4)
                                        ->defaultItems(0)
                                        ->reorderable()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => 
                                            ($state['jenjang'] ?? '') . ' - ' . ($state['institusi'] ?? 'Institusi belum diisi')
                                        )
                                        ->addActionLabel('Tambah Riwayat Pendidikan')
                                        ->reorderableWithButtons()
                                        ->collapsed(),
                                ]),
                        ]),
                ])
                ->columnSpanFull(),
        ]);
    }
}
