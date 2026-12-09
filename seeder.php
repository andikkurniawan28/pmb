<?php
include('koneksi.php');

// Data
$kelompok_utama = [
    ["30", "PERLENGKAPAN UMUM/BHN BANGUNAN", ""],
    ["31", "ALAT LISTRIK", ""],
    ["32", "SUKU CADANG & PERLENGKAPAN MESIN", ""],
    ["33", "KEND. BERMOTOR (UMUM)", ""],
    ["34", "ALAT PERTANIAN", ""],
    ["35", "BAHAN OPERASI", ""],
    ["36", "MESIN PABRIK", ""],
];

$sub_kelompok_utama = [
    ["1","1","BAHAN CAT DAN PERALATAN CAT",null],
    ["1","2","BAHAN BANGUNAN",null],
    ["1","3","ALAT PERKAKAS",null],
    ["1","4","BAHAN PERLENGKAPAN PABRIK",null],
    ["1","5","BAHAN PERLENGKAPAN KANTOR",null],
    ["1","6","BAHAN PAKAIAN",null],
    ["1","8","FACILITY / HOUSEHOLD EQUIPMENT",null],
    ["1","9","ALAT LABORATORIUM",null],
    ["2","1","LIGHTING (LAMPU, LED, TL)",null],
    ["2","2","FITTING",null],
    ["2","3","KABEL & WIRE",null],
    ["2","5","ISOLASI",null],
    ["2","6","SAKLAR & STOP KONTAK",null],
    ["2","8","MOTOR & CONTROL (MOTOR, CONTACTOR, RELAY)",null],
    ["2","A","POWER EQUIPMENT (TRAFO, INVERTER)",null],
    ["2","B","ELECTRONIC COMPONENT",null],
    ["2","C","ELECTRICAL MEASUREMENT & TRANSFORMATION",null],
    ["2","D","ELECTRICAL INSULATION STOCK",null],
    ["2","E","ELECTRICAL MACHINE COMPONENT",null],
    ["3","1","PERLENGKAPAN MESIN",null],
    ["3","2","SEALING & PACKING",null],
    ["3","3","FASTENER",null],
    ["3","4","TRANSMISSION",null],
    ["3","5","HYDRAULIC & PNEUMATIC",null],
    ["3","6","VALVE & PIPING",null],
    ["3","7","FILTER",null],
    ["3","8","INSTRUMENT & ELECTRICAL PART",null],
    ["3","A","BEARING",null],
    ["3","B","WELDING",null],
    ["3","C","LIFTING & MATERIAL HANDLING ACCESSORY",null],
    ["3","D","INTERNAL COMBUSTION ENGINE COMPONENT",null],
    ["3","E","VIBRATION ISOLATION & RESILIENT COMPONENT",null],
    ["4","1","MOBIL",null],
    ["4","2","BUS",null],
    ["4","3","SEPEDA MOTOR",null],
    ["4","4","AMBULANCE",null],
    ["4","5","DAMKAR",null],
    ["4","6","TRAKTOR",null],
    ["4","7","TRUCK",null],
    ["4","8","SUKU CADANG KENDARAAN & MOBILE EQUIPMENT",null],
    ["4","9","MOBILE EQUIPMENT",null],
    ["5","1","ALAT PERTANIAN",null],
    ["5","2","PERLENGKAPAN PERTANIAN",null],
    ["6","1","BAHAN OPERASI TANAMAN",null],
    ["6","2","BAHAN BAKAR",null],
    ["6","3","BAHAN PELUMAS",null],
    ["6","4","BAHAN OPERASI PABRIKASI",null],
    ["6","5","BAHAN PEMBERSIH",null],
    ["6","9","CHEMICALS / CAIRAN KIMIA",null],
    ["7","1","BOILER",null],
    ["7","2","PUTERAN",null],
    ["7","3","MESIN SARINGAN",null],
    ["7","4","POMPA",null],
    ["7","5","KOMPRESSOR",null],
    ["7","6","GEARBOX",null],
    ["7","7","TURBINE UAP",null],
    ["7","8","GENERATOR",null],
    ["7","9","MOTOR LISTRIK",null],
    ["7","A","GILINGIN",null],
    ["7","B","GEARMOTOR",null],
    ["7","C","CRANE & LIFTING EQUIPMENT",null],
    ["7","D","UTILITY & PROCESS EQUIPMENT",null],
    ["7","E","GENERATOR SET",null],
    ["7","F","PRIME MOVER",null],
    ["2","F","PANEL & ENCLOSURE",null],
    ["1","7","DECORATIVE / PROFILE STONE",null],
    ["1","A","DOOR CLOSER",null],
    ["1","C","FAUCET / TAP",null],
    ["1","D","FURNITURE HANDLE / PULL",null],
    ["1","E","GYPSUM BOARD",null],
    ["1","F","HIGH-PRESSURE WATER CLEANER",null],
    ["1","G","RUBBER FLOOR MAT",null],
    ["1","H","STICKER / LABEL PAPER",null],
    ["1","I","TOILET / WATER CLOSET",null],
    ["1","J","TOILET CISTERN / FLUSH TANK",null],
    ["1","K","TOILET FLUSH VALVE",null],
    ["1","L","TOILET SEAT / LID",null],
    ["1","M","TRIM / MOULDING",null],
    ["1","N","VACUUM CLEANER",null],
    ["1","O","WALL CLOCK",null],
    ["1","P","WATER STORAGE TANK / RESERVOIR",null],
    ["1","Q","WELDED WIRE FENCE PANEL / BRC",null],
    ["1","R","WINDOW HOOK / STAY",null],
    ["1","S","WOOD FINISH / POLISH",null],
    ["2","4","ACCUMULATOR CHARGING KIT",null],
    ["2","7","ARMATURE",null],
    ["2","9","CABLE JOINT / SLEEVE",null],
    ["2","G","DETUNED REACTOR",null],
    ["2","H","ELECTRIC BELL",null],
    ["2","I","ELECTRIC HEATER",null],
    ["2","J","ELECTRIC SIREN",null],
    ["2","K","ELECTRICAL EQUIPMENT ENCLOSURE",null],
    ["2","L","ELECTRICAL INSULATING VARNISH",null],
    ["2","M","ELECTRICAL INSULATION TAPE",null],
    ["2","N","ELECTRICAL PLUG",null],
    ["2","O","ELECTRICAL PROTECTIVE DEVICE ENCLOSURE",null],
    ["2","P","FUSE BOX / ENCLOSURE",null],
    ["2","Q","FUSE DISCONNECTOR",null],
    ["2","R","GATE DRIVER BOARD / MODULE",null],
    ["2","S","HEAT / INFRARED LAMP",null],
    ["2","T","INTEGRATED CIRCUIT (IC)",null],
    ["2","U","MOTOR BRAKE RING",null],
    ["2","V","RELAY / TIMER SOCKET",null],
    ["2","W","SOLENOID",null],
    ["2","X","SYNCHRONIZING LAMP",null],
    ["2","Y","TERMINAL BOX",null],
    ["2","Z","VACUUM CIRCUIT BREAKER (VCB)",null],
    ["5","3","SEEDLING / BUD-SET POT TRAY",null],
    ["7","G","BELT / FLAT CONVEYOR",null],
    ["7","H","BOTTLE GRINDING / LAPPING MACHINE",null],
    ["7","I","CANE KICKER",null],
    ["7","J","COMPRESSOR RING / RING SET",null],
    ["7","K","FUEL / OIL DISPENSING PUMP",null],
    ["7","L","GREASE PUMP",null],
    ["7","M","LIQUID RING COMPRESSOR",null],
    ["7","N","MACHINE KNIFE / BLADE",null],
    ["7","O","PELLET DRYER",null],
    ["7","P","PELLET MILL",null],
    ["7","Q","PUMP REPAIR / REPLACEMENT KIT",null],
    ["7","R","SEWING / BAG-CLOSING MACHINE",null],
    ["7","S","SEWING MACHINE SPARE COMPONENT",null],
    ["7","T","SUGAR PACKAGING MACHINE / PACKER",null],
    ["7","U","VACUUM DISTRIBUTOR",null],
    ["7","V","VACUUM PAN STIRRER / AGITATOR",null],
];

$sub_kelompok_utama = [
    ["1","1","BAHAN CAT DAN PERALATAN CAT", null ],
    ["1","2","BAHAN BANGUNAN", null ],
    ["1","3","ALAT PERKAKAS", null ],
    ["1","4","BAHAN PERLENGKAPAN PABRIK", null ],
    ["1","5","BAHAN PERLENGKAPAN KANTOR", null ],
    ["1","6","BAHAN PAKAIAN", null ],
    ["1","8","FACILITY / HOUSEHOLD EQUIPMENT", null ],
    ["1","9","ALAT LABORATORIUM", null ],
    ["2","1","LIGHTING (LAMPU, LED, TL)", null ],
    ["2","2","FITTING", null ],
    ["2","3","KABEL & WIRE", null ],
    ["2","5","ISOLASI", null ],
    ["2","6","SAKLAR & STOP KONTAK", null ],
    ["2","8","MOTOR & CONTROL (MOTOR, CONTACTOR, RELAY)", null ],
    ["2","A","POWER EQUIPMENT (TRAFO, INVERTER)", null ],
    ["2","B","ELECTRONIC COMPONENT", null ],
    ["2","C","ELECTRICAL MEASUREMENT & TRANSFORMATION", null ],
    ["2","D","ELECTRICAL INSULATION STOCK", null ],
    ["2","E","ELECTRICAL MACHINE COMPONENT", null ],
    ["3","1","PERLENGKAPAN MESIN", null ],
    ["3","2","SEALING & PACKING", null ],
    ["3","3","FASTENER", null ],
    ["3","4","TRANSMISSION", null ],
    ["3","5","HYDRAULIC & PNEUMATIC", null ],
    ["3","6","VALVE & PIPING", null ],
    ["3","7","FILTER", null ],
    ["3","8","INSTRUMENT & ELECTRICAL PART", null ],
    ["3","A","BEARING", null ],
    ["3","B","WELDING", null ],
    ["3","C","LIFTING & MATERIAL HANDLING ACCESSORY", null ],
    ["3","D","INTERNAL COMBUSTION ENGINE COMPONENT", null ],
    ["3","E","VIBRATION ISOLATION & RESILIENT COMPONENT", null ],
    ["4","1","MOBIL", null ],
    ["4","2","BUS", null ],
    ["4","3","SEPEDA MOTOR", null ],
    ["4","4","AMBULANCE", null ],
    ["4","5","DAMKAR", null ],
    ["4","6","TRAKTOR", null ],
    ["4","7","TRUCK", null ],
    ["4","8","SUKU CADANG KENDARAAN & MOBILE EQUIPMENT", null ],
    ["4","9","MOBILE EQUIPMENT", null ],
    ["5","1","ALAT PERTANIAN", null ],
    ["5","2","PERLENGKAPAN PERTANIAN", null ],
    ["6","1","BAHAN OPERASI TANAMAN", null ],
    ["6","2","BAHAN BAKAR", null ],
    ["6","3","BAHAN PELUMAS", null ],
    ["6","4","BAHAN OPERASI PABRIKASI", null ],
    ["6","5","BAHAN PEMBERSIH", null ],
    ["6","9","CHEMICALS / CAIRAN KIMIA", null ],
    ["7","1","BOILER", null ],
    ["7","2","PUTERAN", null ],
    ["7","3","MESIN SARINGAN", null ],
    ["7","4","POMPA", null ],
    ["7","5","KOMPRESSOR", null ],
    ["7","6","GEARBOX", null ],
    ["7","7","TURBINE UAP", null ],
    ["7","8","GENERATOR", null ],
    ["7","9","MOTOR LISTRIK", null ],
    ["7","A","GILINGIN", null ],
    ["7","B","GEARMOTOR", null ],
    ["7","C","CRANE & LIFTING EQUIPMENT", null ],
    ["7","D","UTILITY & PROCESS EQUIPMENT", null ],
    ["7","E","GENERATOR SET", null ],
    ["7","F","PRIME MOVER", null ],
    ["2","F","PANEL & ENCLOSURE", null ],
    ["1","7","DECORATIVE / PROFILE STONE", null ],
    ["1","A","DOOR CLOSER", null ],
    ["1","C","FAUCET / TAP", null ],
    ["1","D","FURNITURE HANDLE / PULL", null ],
    ["1","E","GYPSUM BOARD", null ],
    ["1","F","HIGH-PRESSURE WATER CLEANER", null ],
    ["1","G","RUBBER FLOOR MAT", null ],
    ["1","H","STICKER / LABEL PAPER", null ],
    ["1","I","TOILET / WATER CLOSET", null ],
    ["1","J","TOILET CISTERN / FLUSH TANK", null ],
    ["1","K","TOILET FLUSH VALVE", null ],
    ["1","L","TOILET SEAT / LID", null ],
    ["1","M","TRIM / MOULDING", null ],
    ["1","N","VACUUM CLEANER", null ],
    ["1","O","WALL CLOCK", null ],
    ["1","P","WATER STORAGE TANK / RESERVOIR", null ],
    ["1","Q","WELDED WIRE FENCE PANEL / BRC", null ],
    ["1","R","WINDOW HOOK / STAY", null ],
    ["1","S","WOOD FINISH / POLISH", null ],
    ["2","4","ACCUMULATOR CHARGING KIT", null ],
    ["2","7","ARMATURE", null ],
    ["2","9","CABLE JOINT / SLEEVE", null ],
    ["2","G","DETUNED REACTOR", null ],
    ["2","H","ELECTRIC BELL", null ],
    ["2","I","ELECTRIC HEATER", null ],
    ["2","J","ELECTRIC SIREN", null ],
    ["2","K","ELECTRICAL EQUIPMENT ENCLOSURE", null ],
    ["2","L","ELECTRICAL INSULATING VARNISH", null ],
    ["2","M","ELECTRICAL INSULATION TAPE", null ],
    ["2","N","ELECTRICAL PLUG", null ],
    ["2","O","ELECTRICAL PROTECTIVE DEVICE ENCLOSURE", null ],
    ["2","P","FUSE BOX / ENCLOSURE", null ],
    ["2","Q","FUSE DISCONNECTOR", null ],
    ["2","R","GATE DRIVER BOARD / MODULE", null ],
    ["2","S","HEAT / INFRARED LAMP", null ],
    ["2","T","INTEGRATED CIRCUIT (IC)", null ],
    ["2","U","MOTOR BRAKE RING", null ],
    ["2","V","RELAY / TIMER SOCKET", null ],
    ["2","W","SOLENOID", null ],
    ["2","X","SYNCHRONIZING LAMP", null ],
    ["2","Y","TERMINAL BOX", null ],
    ["2","Z","VACUUM CIRCUIT BREAKER (VCB)", null ],
    ["5","3","SEEDLING / BUD-SET POT TRAY", null ],
    ["7","G","BELT / FLAT CONVEYOR", null ],
    ["7","H","BOTTLE GRINDING / LAPPING MACHINE", null ],
    ["7","I","CANE KICKER", null ],
    ["7","J","COMPRESSOR RING / RING SET", null ],
    ["7","K","FUEL / OIL DISPENSING PUMP", null ],
    ["7","L","GREASE PUMP", null ],
    ["7","M","LIQUID RING COMPRESSOR", null ],
    ["7","N","MACHINE KNIFE / BLADE", null ],
    ["7","O","PELLET DRYER", null ],
    ["7","P","PELLET MILL", null ],
    ["7","Q","PUMP REPAIR / REPLACEMENT KIT", null ],
    ["7","R","SEWING / BAG-CLOSING MACHINE", null ],
    ["7","S","SEWING MACHINE SPARE COMPONENT", null ],
    ["7","T","SUGAR PACKAGING MACHINE / PACKER", null ],
    ["7","U","VACUUM DISTRIBUTOR", null ],
    ["7","V","VACUUM PAN STIRRER / AGITATOR", null ],
];

$kategori = [
    ["1","1","1","CAT / COATING UTAMA", null ],
    ["1","1","2","BAHAN DASAR CAT", null ],
    ["1","1","3","THINNER / SOLVENT", null ],
    ["1","1","4","KUAS / ROL / ALAT APLIKASI", null ],
    ["1","1","5","KUAS DAN PERLENGKAPAN PENDUKUNG", null ],
    ["1","1","6","AMPLAS / ABRASIVE", null ],
    ["1","1","7","PUTTY / FILLER / DEMPUL", null ],
    ["1","1","8","ADDITIVE / HARDENER", null ],
    ["1","2","3","KAYU & PANEL", null ],
    ["1","2","5","ATAP & PENUTUP", null ],
    ["1","2","6","LANTAI & KERAMIK", null ],
    ["1","2","7","FINISHING", null ],
    ["1","2","8","KACA & AKSESORIS", null ],
    ["1","2","A","ENGINEERING STOCK / STRUCTURAL FORM", null ],
    ["1","2","B","INSULATION & REFRACTORY", null ],
    ["1","2","D","BUILDING HARDWARE", null ],
    ["1","3","3","ALAT PENGAMAN (K3)", null ],
    ["1","3","4","HAND & WORKSHOP TOOL", null ],
    ["1","3","5","FIRE PROTECTION EQUIPMENT", null ],
    ["1","4","1","GAS CYLINDER", null ],
    ["1","4","2","PALLET", null ],
    ["1","5","1","ATK", null ],
    ["1","5","2","FURNITURE", null ],
    ["1","5","3","TEKNOLOGI DAN KOMUNIKASI", null ],
    ["1","5","4","SECURITY & SURVEILLANCE EQUIPMENT", null ],
    ["1","6","1","BAHAN/KAIN", null ],
    ["1","6","2","KAOS/BAJU/JAS", null ],
    ["1","6","3","AKSESORIS", null ],
    ["1","8","1","AIR CONDITIONER", null ],
    ["1","9","3","ALAT UKUR VOLUMETRIK", null ],
    ["1","9","4","AKSESORI ALAT LABORATORIUM", null ],
    ["1","9","5","LABORATORY WARE", null ],
    ["1","9","6","LAB MEASURING INSTRUMENT", null ],
    ["1","9","7","LAB EQUIPMENT", null ],
    ["2","1","1","LAMPU PIJAR (INCANDESCENT)", null ],
    ["2","1","2","LAMPU NEON (FLUORECENT)", null ],
    ["2","1","3","LAMPU HALOGEN", null ],
    ["2","1","4","LED  (LIGHT EMITTING DIODE)", null ],
    ["2","1","5","HID (HIGH INTENSITY DISCHARGE)", null ],
    ["2","1","6","ARMATUR / KAP LAMPU", null ],
    ["2","1","7","HEADLAMP", null ],
    ["2","2","1","GANTUNG", null ],
    ["2","2","2","TEMPEL", null ],
    ["2","2","3","COLOK", null ],
    ["2","3","1","KABEL LISTRIK", null ],
    ["2","3","2","KABEL DATA & KOMUNIKASI", null ],
    ["2","3","3","KABEL AUDIO & VIDEO", null ],
    ["2","3","4","KABEL OTOMOTIF & INDUSTRI", null ],
    ["2","3","5","KABEL TELEKOMUNIKASI", null ],
    ["2","3","6","KABEL POWER", null ],
    ["2","3","7","BUS BAR", null ],
    ["2","3","8","CABLE ACCESSORIES", null ],
    ["2","5","1","PVC (POLYVINYL CHLORIDE)", null ],
    ["2","5","2","XLPE (CROSS LINKED POLYETHYLEN", null ],
    ["2","5","3","PE (POLYETHYLENE)", null ],
    ["2","5","4","RUBBER / KARET (EPR, EPDM, NEO", null ],
    ["2","5","5","SILICONE RUBBER", null ],
    ["2","5","6","TEFLON (PTFE / FEP)", null ],
    ["2","5","7","PAPER (PILC)", null ],
    ["2","5","8","MICA (MICA TAPE)", null ],
    ["2","5","9","FIBERGLASS", null ],
    ["2","6","1","SEKRING", null ],
    ["2","6","2","SAKLAR", null ],
    ["2","6","3","SOCKET OUTLET", null ],
    ["2","6","4","PUSH BUTTON", null ],
    ["2","6","5","PUSH BUTTON HEAD", null ],
    ["2","8","1","MOTOR LISTRIK", null ],
    ["2","8","2","CONTACTOR", null ],
    ["2","8","3","RELAY", null ],
    ["2","8","4","BREAKER / SWITCHGEAR", null ],
    ["2","8","5","ELECTRICAL AUXILIARY & PROTECTION", null ],
    ["2","8","6","MOTOR STARTER", null ],
    ["2","A","2","DRIVE & STARTER", null ],
    ["2","A","3","POWER SUPPLY & CHARGER", null ],
    ["2","A","4","BATTERY & ENERGY STORAGE", null ],
    ["2","B","1","DISCRETE ELECTRONIC COMPONENT", null ],
    ["2","C","1","ELECTRICAL MEASURING INSTRUMENT", null ],
    ["2","C","2","INSTRUMENT TRANSFORMER", null ],
    ["2","D","1","ELECTRICAL INSULATION SHEET", null ],
    ["2","D","2","ELECTRICAL INSULATION TUBE", null ],
    ["2","E","1","CARBON BRUSH", null ],
    ["2","E","2","HEATING ELEMENT", null ],
    ["2","E","3","SOLENOID COIL", null ],
    ["2","E","4","SHUNT TRIP COIL", null ],
    ["3","1","E","SUKU CADANG BUCKET ELEVATOR", null ],
    ["3","2","1","OIL SEAL", null ],
    ["3","2","2","MECHANICAL SEAL", null ],
    ["3","2","3","GASKET & PACKING", null ],
    ["3","2","5","HYDRAULIC / PNEUMATIC SEAL", null ],
    ["3","2","7","V-RING", null ],
    ["3","2","8","LABYRINTH SEAL", null ],
    ["3","3","1","BAUT / BOLT", null ],
    ["3","3","2","MUR / NUT", null ],
    ["3","3","3","SCREW / SKRUP", null ],
    ["3","3","4","RETAINING RING / CIRCLIP", null ],
    ["3","3","5","COTTER / SPLIT PIN", null ],
    ["3","3","6","NAIL / PAKU", null ],
    ["3","3","7","RIVET", null ],
    ["3","4","1","SHAFT / POROS", null ],
    ["3","4","2","GEAR / PINION COMPONENT", null ],
    ["3","4","3","SPROCKET", null ],
    ["3","4","4","PULLEY", null ],
    ["3","4","5","CHAIN", null ],
    ["3","4","7","COUPLING", null ],
    ["3","4","8","TRANSMISSION BELT / V-BELT", null ],
    ["3","4","9","COUPLING ELEMENT", null ],
    ["3","4","D","STRUKTUR & FABRIKASI", null ],
    ["3","4","E","SUPPORT & HOLDER", null ],
    ["3","4","F","TRANSMISI RINGAN", null ],
    ["3","4","G","COVER & PROTEKSI", null ],
    ["3","4","I","PEGAS", null ],
    ["3","5","1","ACTUATOR", null ],
    ["3","5","2","AIR PREPARATION", null ],
    ["3","6","1","PIPE & TUBE", null ],
    ["3","6","2","PIPE FITTING / HOSE", null ],
    ["3","6","3","VALVE", null ],
    ["3","6","4","PIPING SPECIALTY", null ],
    ["3","7","3","FILTER OBJECT TYPE", null ],
    ["3","7","4","FILTER MEDIA", null ],
    ["3","8","2","PROCESS INSTRUMENTATION", null ],
    ["3","8","3","CONTROL & AUTOMATION", null ],
    ["3","8","4","MEASURING & TEST INSTRUMENT", null ],
    ["3","A","1","BALL BEARING", null ],
    ["3","A","2","ROLLER BEARING", null ],
    ["3","A","3","NEEDLE BEARING", null ],
    ["3","A","4","PLAIN / SLIDING BEARING", null ],
    ["3","A","5","INSERT BEARING", null ],
    ["3","A","6","BEARING UNIT", null ],
    ["3","A","7","SPECIAL BEARING", null ],
    ["3","A","8","BEARING HOUSING & ACCESSORIES", null ],
    ["3","B","1","WELDING ELECTRODE", null ],
    ["3","B","2","WELDING WIRE / FILLER ROD", null ],
    ["3","B","3","WELDING FLUX", null ],
    ["3","B","4","WELDING TORCH", null ],
    ["3","B","5","WELDING MACHINE", null ],
    ["3","C","1","WIRE ROPE", null ],
    ["3","C","2","LIFTING SLING", null ],
    ["3","D","1","ENGINE PISTON", null ],
    ["3","D","2","ENGINE PISTON RING", null ],
    ["3","D","3","PISTON PIN", null ],
    ["3","D","4","ROCKER ARM", null ],
    ["3","D","5","STARTER MOTOR", null ],
    ["3","D","6","RADIATOR", null ],
    ["3","D","7","CHARGING ALTERNATOR", null ],
    ["3","D","8","CYLINDER LINER", null ],
    ["3","E","1","ANTI-VIBRATION MOUNT", null ],
    ["3","E","2","ELASTOMER SPRING", null ],
    ["4","1","1","PICKUP", null ],
    ["4","1","2","MOBIL PENUMPANG", null ],
    ["4","2","1","BUS", null ],
    ["4","3","1","SEPEDA MOTOR", null ],
    ["4","4","1","AMBULANCE", null ],
    ["4","5","1","DAMPAR", null ],
    ["4","6","1","TRAKTOR", null ],
    ["4","7","1","TRUK", null ],
    ["4","8","1","TIRE / BAN", null ],
    ["4","8","2","INNER TUBE", null ],
    ["4","8","3","RIM / VELG", null ],
    ["4","8","4","BRAKE PAD", null ],
    ["4","8","5","AIR RESERVOIR", null ],
    ["4","8","6","BRAKE CUP", null ],
    ["4","8","7","BRAKE DRUM", null ],
    ["4","8","8","CLUTCH PRESSURE PLATE", null ],
    ["4","8","9","CLUTCH DISC", null ],
    ["4","8","A","WHEEL CYLINDER", null ],
    ["4","8","B","VEHICLE HORN", null ],
    ["4","8","C","BRAKE MASTER CYLINDER", null ],
    ["4","9","1","FORKLIFT", null ],
    ["4","9","2","WHEEL LOADER", null ],
    ["4","9","3","MINI EXCAVATOR", null ],
    ["5","1","1","ALAT TANGAN (CANGKUL, ARIT, PARANG, DLL)", null ],
    ["5","1","2","ALAT GALI & OLAH TANAH (SEKOP, GARPU TANAH)", null ],
    ["5","1","3","ALAT SEMPROT (SPRAYER, NOZZLE)", null ],
    ["5","1","4","POMPA PERTANIAN", null ],
    ["5","1","5","TRAKTOR & IMPLEMENT", null ],
    ["5","1","6","MESIN POTONG (BRUSH CUTTER, CHAINSAW)", null ],
    ["5","1","7","SELANG & AKSESORINYA", null ],
    ["5","2","1","SELANG", null ],
    ["5","2","2","NOZZLE", null ],
    ["5","2","3","SPRAYER TANK", null ],
    ["5","2","4","APD PERTANIAN", null ],
    ["5","2","5","WADAH", null ],
    ["6","1","1","PUPUK TUNGGAL", null ],
    ["6","1","2","PUPUK MAJEMUK", null ],
    ["6","1","3","INSEKTISIDA", null ],
    ["6","1","4","HERBISIDA", null ],
    ["6","1","5","FUNGISIDA", null ],
    ["6","1","6","RODENTISIDA", null ],
    ["6","1","7","ZAT PENGATUR TUMBUH", null ],
    ["6","1","8","BAHAN PEMBENAH TANAH", null ],
    ["6","2","1","BAHAN BAKAR CAIR", null ],
    ["6","2","2","AMPAS TEBU / BAGASSE", null ],
    ["6","2","3","KAYU BAKAR", null ],
    ["6","2","4","ARANG", null ],
    ["6","2","5","SEKAM", null ],
    ["6","2","6","BATUBARA", null ],
    ["6","2","7","GAS BAHAN BAKAR", null ],
    ["6","3","1","MINYAK PELUMAS / OIL", null ],
    ["6","3","3","PELUMAS RANTAI", null ],
    ["6","3","4","PELUMAS KHUSUS", null ],
    ["6","4","1","BAHAN KIMIA PROSES", null ],
    ["6","4","2","BAHAN KIMIA / REAGEN LABORATORIUM", null ],
    ["6","4","3","BAHAN KEMASAN", null ],
    ["6","4","4","BAHAN PENJERNIH / PEMURNIAN", null ],
    ["6","4","5","BAHAN PENGOLAHAN AIR", null ],
    ["6","4","6","BAHAN PENGENDALIAN KERAK & KOROSI", null ],
    ["6","4","7","ADHESIVE & SEALANT", null ],
    ["6","5","1","CHEMICAL CLEANER", null ],
    ["6","5","2","DETERGENT / SABUN", null ],
    ["6","5","3","DEGREASER", null ],
    ["6","5","4","DISINFECTANT", null ],
    ["6","5","5","DESCALER", null ],
    ["6","5","6","SOLVENT CLEANER", null ],
    ["6","5","7","BAHAN PEMBERSIH ABRASIF", null ],
    ["6","9","1","INDUSTRIAL GAS", null ],
    ["7","2","1","HIGHT GRADE", null ],
    ["7","2","2","LOW GRADE", null ],
    ["7","2","3","SUGAR DRYER & COOLER", null ],
    ["7","2","4","SUGAR GRADER/VIBRATING SCREEN", null ],
    ["7","2","5","BUCKET ELEVATOR", null ],
    ["7","3","1","DSM", null ],
    ["7","3","2","DECANTER", null ],
    ["7","3","3","ROTARY VACUUM FILTER", null ],
    ["7","3","4","ROTARY SCREEN", null ],
    ["7","3","5","FILTER PRESS", null ],
    ["7","3","6","ROTARY LEAF FILTER", null ],
    ["7","4","1","POMPA CENTRIFUGAL", null ],
    ["7","4","2","POMPA ROTARY LOBE", null ],
    ["7","4","3","POMPA SCREW", null ],
    ["7","4","4","POMPA GEAR", null ],
    ["7","4","5","POMPA ROTA", null ],
    ["7","4","6","POMPA VAKUM", null ],
    ["7","4","7","POMPA AIR", null ],
    ["7","4","8","POMPA DOSING", null ],
    ["7","4","9","POMPA HIDROLIK", null ],
    ["7","4","A","POMPA PELUMAS", null ],
    ["7","4","B","POMPA CELUP/SUBMERSIBLE", null ],
    ["7","4","C","POMPA TEKANAN TINGGI", null ],
    ["7","5","1","KOMPRESOR PISTON", null ],
    ["7","5","2","KOMPRESOR SCREW", null ],
    ["7","5","3","KOMPRESOR SENTRIFUGAL", null ],
    ["7","5","4","KOMPRESOR AXIAL", null ],
    ["7","6","1","HELICAL", null ],
    ["7","6","2","PLANETARY", null ],
    ["7","6","3","BEVEL", null ],
    ["7","6","4","WORM", null ],
    ["7","6","5","CYCLOIDAL", null ],
    ["7","6","6","HELICAL BEVEL", null ],
    ["7","B","1","PLANETARY", null ],
    ["7","C","1","OVERHEAD CRANE", null ],
    ["7","C","2","MONORAIL CRANE", null ],
    ["7","C","3","HOIST", null ],
    ["7","D","1","COOLING TOWER", null ],
    ["7","D","2","BLOWER / INDUSTRIAL FAN", null ],
    ["7","D","3","AGITATOR", null ],
    ["7","D","4","DUST COLLECTOR", null ],
    ["7","D","5","MAGNETIC SEPARATOR", null ],
    ["7","E","1","GENERATOR SET", null ],
    ["7","F","1","INTERNAL COMBUSTION ENGINE", null ],
    ["7","D","6","HYDRAULIC BALING PRESS", null ],
    ["4","8","D","COMBINATION LAMP", null ],
    ["1","4","3","ROPE & CORDAGE", null ],
    ["3","3","8","THREADED ROD", null ],
    ["2","1","8","EMERGENCY LIGHT", null ],
    ["2","1","9","FLASHLIGHT", null ],
    ["2","1","A","ROTARY BEACON", null ],
    ["2","1","B","PILOT LAMP", null ],
    ["6","3","5","BRAKE FLUID", null ],
    ["3","1","1","SUKU CADANG PESAWAT PENGANGKAT", null ],
    ["3","1","2","SUKU CADANG CARRIER CONVEYOR", null ],
    ["3","1","3","SUKU CADANG CANE PREPARATION", null ],
    ["3","1","6","SUKU CADANG PUTERAN", null ],
    ["3","1","8","SUKU CADANG POMPA", null ],
    ["3","1","F","BUSHING", null ],
    ["3","1","G","SUKU CADANG PELLET MILL", null ],
    ["7","D","7","ROOF TURBINE VENTILATOR", null ],
    ["4","8","E","BRAKE DISC", null ],
    ["4","8","F","BRAKE PLUNGER", null ],
    ["1","2","C","CONSTRUCTION BULK MATERIAL", null ],
    ["4","8","G","IGNITION SWITCH", null ],
    ["3","3","9","STUD BOLT", null ],
    ["2","C","3","POWER & GENERAL TRANSFORMER", null ],
    ["3","C","3","WIRE ROPE CLAMP", null ],
    ["3","4","A","FLEXIBLE TRANSMISSION ELEMENT", null ],
    ["3","2","6","DIAPHRAGM", null ],
    ["1","8","2","ELECTRIC FAN", null ],
    ["2","3","9","ENAMELED WIRE", null ],
    ["4","8","H","FLASHER RELAY", null ],
    ["2","1","C","FLUORESCENT STARTER", null ],
    ["2","E","5","IGBT", null ],
    ["2","D","3","PORCELAIN INSULATOR", null ],
    ["1","3","6","SPECIALTY TOOL", null ],
    ["1","4","4","TARPAULIN", null ],
    ["2","1","D","TRAFFIC WAND", null ],
    ["1","8","3","WASTE BIN", null ],
    ["1","4","5","WHEELBARROW", null ],
    ["3","6","5","VALVE COMPONENT", null ],
    ["3","D","9","FLYWHEEL", null ],
    ["3","1","H","SLEEVE", null ],
    ["4","8","M","BALL JOINT", null ],
    ["4","8","I","DOOR WEATHERSTRIP", null ],
    ["3","1","5","SUKU CADANG PESAWAT UAP", null ],
    ["2","D","4","INSULATOR ROLLER", null ],
    ["4","8","J","SPARK PLUG", null ],
    ["2","6","6","SELECTOR SWITCH", null ],
    ["1","4","6","FOLDING CART", null ],
    ["2","6","7","STAR-DELTA SWITCH", null ],
    ["6","5","8","TIRE POLISH / TIRE DRESSING", null ],
    ["2","F","1","ELECTRICAL PANEL ENCLOSURE", null ],
    ["2","A","5","VOLTAGE STABILIZER", null ],
    ["2","B","2","POWER MODULE", null ],
    ["3","1","I","RUBBER BUFFER / MOUNT", null ],
    ["3","1","J","ROTOR ASSEMBLY", null ],
    ["3","1","K","ROTOR DISC", null ],
    ["3","2","9","CARBON / GRAPHITE RING", null ],
    ["3","2","A","3-2 SEALING & PACKING", null ],
    ["3","3","A","ANCHOR BOLT", null ],
    ["3","B","6","SOLDER WIRE", null ],
    ["3","D","A","FUEL PUMP", null ],
    ["4","8","K","CLUTCH RELEASE BEARING", null ],
    ["4","8","L","UNIVERSAL JOINT / CROSS JOINT", null ],
    ["7","4","D","VERTICAL TURBINE PUMP", null ],
    ["7","4","E","MIXED FLOW PUMP", null ],
    ["7","D","8","METAL DETECTOR", null ],
    ["1","2","1","BAMBOO POLE / MATERIAL", null ],
    ["1","2","2","BRONZE BLOCK", null ],
    ["1","2","4","FIBERGLASS SHEET", null ],
    ["1","2","9","METAL WIRE MESH / SCREEN", null ],
    ["1","2","E","NATURAL-FIBER ROPE / CORDAGE", null ],
    ["1","2","F","ROCKWOOL WIRE BLANKET", null ],
    ["1","2","G","STEEL WOOL", null ],
    ["1","2","H","TIN METAL / BANGKA TIN", null ],
    ["1","2","I","VERMICULITE", null ],
    ["1","3","1","BROOM / CLEANING BRUSH", null ],
    ["1","3","2","CANE CUTTER CUTTING EDGE / TIP", null ],
    ["1","3","7","CIRCULAR SAW", null ],
    ["1","3","8","FACE MASK — NON-RESPIRATOR", null ],
    ["1","3","9","FEATHER DUSTER / KEMOCENG", null ],
    ["1","3","A","GLASS CUTTER", null ],
    ["1","3","B","HOLE SAW", null ],
    ["1","3","C","MANUAL DRUM LIFTER", null ],
    ["1","3","D","MOP / FLOOR CLEANING TOOL", null ],
    ["1","3","E","PUNCH / DRIFT", null ],
    ["1","3","F","SAFETY SHOES", null ],
    ["1","3","G","TROWEL / CETOK", null ],
    ["1","3","H","UTILITY CUTTER / KNIFE", null ],
    ["1","3","I","VOLTAGE TEST PEN / TESTER", null ],
    ["1","3","J","WINDSOCK", null ],
    ["1","5","5","DIGITAL VIDEO RECORDER (DVR)", null ],
    ["1","9","1","BOD BOTTLE", null ],
    ["1","9","2","BOTTLE-TOP DISPENSER", null ],
    ["1","9","8","LABORATORY RUBBER STOPPER / PLUG", null ],
    ["1","9","9","LABORATORY SAMPLE BOTTLE", null ],
    ["1","9","A","LABORATORY SIEVE RACK", null ],
    ["1","9","B","LABORATORY TEST KIT", null ],
    ["1","9","C","ORBITAL SHAKER", null ],
    ["3","1","4","CANE CUTTER DISC / DISC HOLDER", null ],
    ["3","1","7","CRANE TRAVEL WHEEL", null ],
    ["3","1","9","CURRENT COLLECTOR TROLLEY", null ],
    ["3","1","A","DRIVE WHEEL", null ],
    ["3","1","B","GUIDE COLLAR", null ],
    ["3","1","C","KING PIN", null ],
    ["3","1","D","LABORATORY STIRRING ROD", null ],
    ["3","1","L","LOCOMOTIVE WHEEL", null ],
    ["3","1","M","MACHINE COVER", null ],
    ["3","1","N","MOUNTING BRACKET", null ],
    ["3","1","O","PERFORATED / FILTER SCREEN PLATE", null ],
    ["3","1","P","PLUNGER GUIDE", null ],
    ["3","1","Q","RETAINING / MACHINE PIN", null ],
    ["3","1","R","ROD END / SOCKET HEAD", null ],
    ["3","1","S","SCRAPER RING", null ],
    ["3","1","T","TIE ROD END", null ],
    ["3","1","U","WHEEL HUB / HUB", null ],
    ["3","2","B","BELLOWS", null ],
    ["3","2","C","MECHANICAL CUP SEAL / PLUNGER CUP", null ],
    ["3","2","D","SEAL KIT", null ],
    ["3","2","E","SEALING COLLAR", null ],
    ["3","2","F","VANE SEAL", null ],
    ["3","6","6","DRAIN VALVE", null ],
    ["3","6","7","JET EJECTOR / AIR EJECTOR", null ],
    ["3","6","8","NEEDLE VALVE", null ],
    ["3","6","9","PLUG COCK / PLUG VALVE", null ],
    ["3","6","A","REVERSING VALVE", null ],
    ["3","6","B","SIPHON", null ],
    ["3","8","1","CALIBRATION WEIGHT", null ],
    ["3","8","5","COLOR SENSOR", null ],
    ["3","8","6","CONDUCTIVITY / RESISTIVITY ANALYZER", null ],
    ["3","8","7","COUNTER / TOTALIZER", null ],
    ["3","8","8","DIGITAL TACHOMETER / STROBOSCOPE", null ],
    ["3","8","9","DISPLACEMENT ENCODER", null ],
    ["3","8","A","ELECTRICAL SWITCH — GENERAL", null ],
    ["3","8","B","ENERGY METER / KWH METER", null ],
    ["3","8","C","FLOW COMPUTER", null ],
    ["3","8","D","FLOW DETECTOR / SWITCH", null ],
    ["3","8","E","GAS / CO2 ANALYZER", null ],
    ["3","8","F","INSTRUMENT POINTER", null ],
    ["3","8","G","LEVEL SENSOR", null ],
    ["3","8","H","LEVEL TRANSMITTER", null ],
    ["3","8","I","LIMIT / LEVEL SWITCH", null ],
    ["3","8","J","PLC / REMOTE I/O TERMINAL BASE", null ],
    ["3","8","K","POWER FACTOR CONTROLLER", null ],
    ["3","8","L","POWER QUALITY ANALYZER", null ],
    ["3","8","M","PURITY ANALYZER", null ],
    ["3","8","N","RECORDER CONSUMABLE", null ],
    ["3","8","O","REMOTE I/O ETHERNET ADAPTER", null ],
    ["3","8","P","SENSOR CONTROLLER", null ],
    ["3","8","Q","SIGNAL CONVERTER", null ],
    ["3","8","R","SPECTROPHOTOMETER", null ],
    ["3","8","S","TEMPERATURE GAUGE / METER", null ],
    ["3","8","T","THERMISTOR", null ],
    ["3","8","U","THERMO-HYGROMETER", null ],
    ["3","8","V","ULTRASONIC SENSOR", null ],
    ["3","8","W","VIBRATION ANALYZER / METER", null ],
    ["4","8","N","BRAKE BOOSTER REPAIR KIT", null ],
    ["4","8","O","BRAKE CABLE", null ],
    ["4","8","P","CLUTCH CABLE", null ],
    ["4","8","Q","CLUTCH MASTER CYLINDER", null ],
    ["4","8","R","CLUTCH MASTER CYLINDER REPAIR KIT", null ],
    ["4","8","S","CLUTCH REPAIR KIT", null ],
    ["4","8","T","FUEL INJECTOR", null ],
    ["4","8","U","FUEL TANK CAP", null ],
    ["4","8","V","IDLER ARM", null ],
    ["4","8","W","IGNITION DISTRIBUTOR / DELCO", null ],
    ["4","8","X","SPARK PLUG / IGNITION CABLE", null ],
    ["4","8","Y","TRACTOR LIFT ARM LINK", null ],
    ["4","8","Z","VEHICLE SHOCK ABSORBER", null ],
    ["6","4","A","ANTIFOAM / DEFOAMER", null ],
    ["6","4","B","BIOCIDE", null ],
    ["6","4","C","COAGULANT", null ],
    ["6","4","D","FLOCCULANT", null ],
    ["6","4","E","GLYCERIN", null ],
    ["6","4","F","GRAPHITE POWDER", null ],
    ["6","4","G","INKJET CODING PRINTER CONSUMABLE", null ],
    ["6","4","H","KIESELGUHR / DIATOMACEOUS EARTH", null ],
    ["6","4","I","MERCURY", null ],
    ["6","4","J","PH ADJUSTER", null ],
    ["6","4","K","PROTECTIVE COATING", null ],
    ["6","4","L","SODIUM CHLORIDE / SALT", null ],
    ["6","4","M","SOOT REMOVER", null ],
    ["6","4","N","SURFACTANT / PROCESS AID", null ],
    ["6","4","O","ACTIVATED CARBON", null ],
    ["6","4","P","ANTI-SEIZE COMPOUND", null ],
    ["7","B","2","GEARMOTOR — GENERAL / UNSPECIFIED TYPE", null ],
    ["7","6","7","GEARBOX — GENERAL / TYPE UNSPECIFIED", null ],
    ["3","A","9","BEARING — GENERAL / TYPE UNSPECIFIED", null ],
    ["2","1","E","LAMP — GENERAL / TECHNOLOGY UNSPECIFIED", null ],
    ["3","1","V","MECHANICAL CLAMP — APPLICATION UNSPECIFIED", null ],
    ["2","1","F","SPOT / FLOOD LAMP — TECHNOLOGY UNSPECIFIED", null ],
    ["7","4","F","VERTICAL PUMP — TYPE UNSPECIFIED", null ],
    ["3","2","4","SEAL — GENERAL / TYPE UNSPECIFIED", null ],
    ["2","E","6","ELECTROMAGNETIC COIL — FUNCTION UNSPECIFIED", null ],
    ["2","2","4","LAMPHOLDER / FITTING — MOUNTING UNSPECIFIED", null ],
    ["3","6","C","VALVE — GENERAL / TYPE UNSPECIFIED", null ],
    ["7","5","5","COMPRESSOR — GENERAL / TYPE UNSPECIFIED", null ],
    ["3","1","W","FLEXIBLE JOINT / LINKAGE — GENERAL / APPLICATION UNSPECIFIED", null ],
    ["3", "2", "0", "",null],
    ["3", "3", "0", "",null],
    ["3", "7", "0", "",null],
    ["6", "2", "0", "",null],
    ["6", "4", "0", "",null],
];

$sub_kategori = [
    ["1","1","1","1","CAT BESI", null ],
    ["1","1","1","2","CAT KAYU", null ],
    ["1","1","1","3","CAT TEMBOK", null ],
    ["1","1","1","4","CAT LANTAI", null ],
    ["1","1","1","5","CAT GENTING", null ],
    ["1","1","2","1","MENI", null ],
    ["1","1","2","2","PLAMIR", null ],
    ["1","1","2","3","DEMPUL", null ],
    ["1","1","3","1","KERTAS GOSOK", null ],
    ["1","1","3","2","PENGENCER CAT", null ],
    ["1","1","4","1","KUAS", null ],
    ["1","1","4","2","KAPI", null ],
    ["1","1","4","3","SPRAYER", null ],
    ["1","1","5","1","LEM", null ],
    ["1","1","5","2","ISOLASI", null ],
    ["1","2","3","1","BENING", null ],
    ["1","2","3","2","CERMIN", null ],
    ["1","2","3","3","MOTIF", null ],
    ["1","2","3","4","TIMBER", null ],
    ["1","2","A","1","PLATE / SHEET", null ],
    ["1","2","A","2","ROUND BAR", null ],
    ["1","2","A","3","FLAT BAR", null ],
    ["1","2","A","4","ANGLE", null ],
    ["1","2","A","5","CHANNEL", null ],
    ["1","2","A","6","BEAM / WF", null ],
    ["1","2","A","7","HOLLOW SECTION", null ],
    ["1","2","A","8","REBAR", null ],
    ["1","2","A","A","SQUARE BAR", null ],
    ["1","2","A","B","METAL FOIL", null ],
    ["1","2","A","C","METAL WIRE", null ],
    ["1","2","B","1","THERMAL INSULATION", null ],
    ["1","2","B","2","REFRACTORY", null ],
    ["1","2","D","2","WALL PLUG / ANCHOR", null ],
    ["1","2","D","3","PADLOCK / GEMBOK", null ],
    ["1","3","3","2","EARPLUG", null ],
    ["1","3","4","1","DRILL BIT", null ],
    ["1","3","4","2","WRENCH / SPANNER", null ],
    ["1","3","4","3","SOCKET TOOL", null ],
    ["1","3","4","4","PLIERS", null ],
    ["1","3","4","5","HAMMER", null ],
    ["1","3","4","6","TUBE EXPANDER", null ],
    ["1","3","4","7","SAW / SAW BLADE", null ],
    ["1","3","4","8","PULLER", null ],
    ["1","3","4","9","MEASURING TAPE", null ],
    ["1","3","4","A","DRILL CHUCK", null ],
    ["1","3","4","B","CHISEL / PAHAT", null ],
    ["1","3","4","C","FILE / KIKIR", null ],
    ["1","3","4","D","SCREWDRIVER", null ],
    ["1","3","4","E","VISE / RAGUM", null ],
    ["1","3","4","F","JACK / DONGKRAK", null ],
    ["1","3","4","G","SPIRIT LEVEL", null ],
    ["1","3","4","H","VERNIER CALIPER", null ],
    ["1","3","4","I","WIRE BRUSH", null ],
    ["1","3","4","J","GRINDING WHEEL", null ],
    ["1","3","4","K","HAND GRINDER", null ],
    ["1","3","5","1","FIRE EXTINGUISHER", null ],
    ["1","3","5","2","HYDRANT PILLAR", null ],
    ["1","3","5","3","HYDRANT BOX", null ],
    ["1","3","5","4","FIRE HOSE NOZZLE", null ],
    ["1","5","1","1","ALAT TULIS", null ],
    ["1","5","1","2","PERLENGKAPAN KERTAS", null ],
    ["1","5","1","3","PERLENGKAPAN PLASTIK", null ],
    ["1","5","1","4","PENYIMPAN DOKUMEN", null ],
    ["1","5","1","5","ALAT BANTU KANTOR", null ],
    ["1","5","2","1","MEJA", null ],
    ["1","5","2","2","KURSI", null ],
    ["1","5","2","3","LEMARI", null ],
    ["1","5","2","4","RAK", null ],
    ["1","5","3","1","HARDWARE", null ],
    ["1","5","3","2","NETWORK", null ],
    ["1","5","3","3","PERLENGKAPAN LAINNYA", null ],
    ["1","5","3","4","IT / COMMUNICATION EQUIPMENT", null ],
    ["1","5","4","1","CCTV CAMERA", null ],
    ["1","6","1","1","KAIN KATON", null ],
    ["1","6","1","2","KAIN JEANS", null ],
    ["1","6","1","3","KAIN SEPATU", null ],
    ["1","6","2","1","BAJU HAZMAT", null ],
    ["1","6","2","2","JAS HUJAN", null ],
    ["1","6","2","3","KAOS OLAH RAGA", null ],
    ["1","6","3","1","MASKER MEDIS", null ],
    ["1","6","3","2","SARUNG TANGAN", null ],
    ["1","6","3","3","SAFETY GOGGLES", null ],
    ["1","9","3","1","BURET", null ],
    ["1","9","4","1","KLEM BURET", null ],
    ["1","9","5","1","BEAKER", null ],
    ["1","9","5","2","GRADUATED CYLINDER", null ],
    ["1","9","5","3","PIPETTE", null ],
    ["1","9","5","4","ERLENMEYER FLASK", null ],
    ["1","9","5","5","VOLUMETRIC FLASK", null ],
    ["1","9","5","6","TEST TUBE", null ],
    ["1","9","5","7","FILTER FLASK", null ],
    ["1","9","5","8","CUVETTE", null ],
    ["1","9","5","9","WATCH GLASS", null ],
    ["1","9","5","A","FUNNEL", null ],
    ["1","9","5","B","PETRI DISH", null ],
    ["1","9","5","C","MORTAR & PESTLE", null ],
    ["1","9","5","D","LAB TRAY", null ],
    ["1","9","5","E","LABORATORY CONDENSER", null ],
    ["1","9","6","1","THERMOMETER", null ],
    ["1","9","6","2","REFRACTOMETER", null ],
    ["1","9","6","3","PH METER", null ],
    ["1","9","6","4","TDS METER", null ],
    ["1","9","6","5","TURBIDITY METER", null ],
    ["1","9","6","6","HYDROMETER", null ],
    ["1","9","6","7","MOISTURE ANALYZER", null ],
    ["1","9","6","8","MICROSCOPE", null ],
    ["1","9","7","1","SIEVE SHAKER", null ],
    ["1","9","7","2","WATER DISTILLER", null ],
    ["1","9","7","3","AUTOCLAVE", null ],
    ["1","9","7","4","LABORATORY OVEN", null ],
    ["1","9","7","5","INCUBATOR", null ],
    ["1","9","7","6","LAMINAR AIR FLOW CABINET", null ],
    ["1","9","7","7","COD REACTOR", null ],
    ["1","9","7","8","AUTOMATIC TITRATOR", null ],
    ["1","9","7","9","MAGNETIC STIRRER", null ],
    ["1","9","7","A","GLASS BEAD STERILIZER", null ],
    ["2","1","1","1","BOHLAM BENING", null ],
    ["2","1","1","2","BOHLAM BURAM", null ],
    ["2","1","1","3","LAMPU DEKORASI", null ],
    ["2","1","2","1","TL (TUBE LAMP)", null ],
    ["2","1","2","2","FCL (FLUORECENT CYRCLE LAMP)", null ],
    ["2","1","2","3","CFL (COMPACT FLUORESCENT LAMP)", null ],
    ["2","1","4","1","LED BULK", null ],
    ["2","1","4","2","LED TUBE", null ],
    ["2","1","4","3","LED DOWNLIGHT", null ],
    ["2","1","4","4","LED SPOTLIGHT", null ],
    ["2","1","4","5","LED PANEL", null ],
    ["2","1","5","1","XENON", null ],
    ["2","1","5","2","MERKURI", null ],
    ["2","1","5","3","NATRIUM BERTEKANAN TINGGI (HPS)", null ],
    ["2","1","5","4","NATRIUM BERTEKANAN RENDAH (LPS)", null ],
    ["2","2","1","1","ULIR (STNDART)", null ],
    ["2","2","1","2","STRING LIGHT", null ],
    ["2","2","1","3","BAYONET", null ],
    ["2","2","2","1","BULAT", null ],
    ["2","2","2","2","SEGI EMPAT", null ],
    ["2","2","2","3","SEGI BANYAK", null ],
    ["2","2","3","1","STANDART", null ],
    ["2","2","3","2","KOMBINASI", null ],
    ["2","2","3","3","FLEKSIBEL", null ],
    ["2","3","1","1","NYA (SERABUT TUNGGAL)", null ],
    ["2","3","1","2","KABEL POWER NYM", null ],
    ["2","3","1","3","KABEL POWER NYA", null ],
    ["2","3","2","1","UTP (UNSHIELDED TWISTED PAIR)", null ],
    ["2","3","2","2","NYM (SERABUT GANDA)", null ],
    ["2","3","2","3","COAXIAL (KOAKSIAL)", null ],
    ["2","3","2","4","FIBER OPTIK", null ],
    ["2","3","2","5","USB CABLE", null ],
    ["2","3","3","1","RCA", null ],
    ["2","3","3","2","HDMI", null ],
    ["2","3","3","3","NYY (ISOLASI PVC)", null ],
    ["2","3","3","4","XLR", null ],
    ["2","3","3","5","OPTICAL (TOSLINK)", null ],
    ["2","3","4","3","KABEL SERVO / CONTROL CABLE", null ],
    ["2","3","4","4","NYAF (SERABUT FLEKSIBEL)", null ],
    ["2","3","5","1","KABEL TELEPON (4 CORE / 6 CORE)", null ],
    ["2","3","5","2","DROP CABLE (FIBER-TO-HOME)", null ],
    ["2","3","5","3","KABEL AERIAL / ADSS", null ],
    ["2","3","5","5","NYMHY (ISOLASI GANDA)", null ],
    ["2","3","5","6","KABEL FLEKSIBEL (SERABUT)", null ],
    ["2","3","7","1","BUS BAR CLAMP", null ],
    ["2","3","8","1","CABLE LUG / SKUN", null ],
    ["2","3","8","2","CABLE CONNECTOR / TERMINAL", null ],
    ["2","3","8","3","CABLE CLAMP", null ],
    ["2","3","8","4","CABLE TIE", null ],
    ["2","3","8","5","CABLE DUCT", null ],
    ["2","3","8","6","CABLE TRAY", null ],
    ["2","3","8","7","JUNCTION BOX", null ],
    ["2","6","2","1","ALAT LISTRIK RINGAN", null ],
    ["2","6","2","2","INDUSTRI", null ],
    ["2","6","2","3","OTOMOTIF", null ],
    ["2","6","2","4","ELEKTRONIK", null ],
    ["2","6","2","5","OTOMASI", null ],
    ["2","8","1","1","MOTOR AC 3 PHASE", null ],
    ["2","8","1","2","MOTOR AC 1 PHASE", null ],
    ["2","8","1","3","MOTOR DC", null ],
    ["2","8","2","1","CONTACTOR CONTACT", null ],
    ["2","8","4","1","MCB", null ],
    ["2","8","4","2","MCCB", null ],
    ["2","8","4","3","ACB (AIR CIRCUIT BREAKER)", null ],
    ["2","8","4","4","NFB (NO FUSE BREAKER)", null ],
    ["2","8","5","2","CAPACITOR / CAPACITOR BANK", null ],
    ["2","8","5","3","VOLTAGE REGULATOR / AVR", null ],
    ["2","A","2","1","INVERTER VSD", null ],
    ["2","A","2","2","SOFT STARTER", null ],
    ["2","A","3","1","AC/DC POWER ADAPTER", null ],
    ["2","A","3","2","BATTERY CHARGER", null ],
    ["2","A","3","3","DC POWER SUPPLY", null ],
    ["2","A","4","1","BATTERY", null ],
    ["2","B","1","1","DIODE / RECTIFIER", null ],
    ["2","B","1","2","TRANSISTOR", null ],
    ["2","B","1","3","VARISTOR", null ],
    ["2","B","1","4","RESISTOR / POTENTIOMETER", null ],
    ["2","C","1","1","AMMETER", null ],
    ["2","C","2","1","CURRENT TRANSFORMER", null ],
    ["3","1","E","1","BUCKET ELEVATOR BUCKET", null ],
    ["3","1","E","2","BUCKET ELEVATOR SHAFT", null ],
    ["3","1","E","3","BUCKET ELEVATOR WHEEL", null ],
    ["3","1","E","4","BUCKET ELEVATOR BELT", null ],
    ["3","2","0","4","O-RING", null ],
    ["3","3","0","4","RING / WASHER", null ],
    ["3","4","1","1","GENERAL", null ],
    ["3","4","1","2","FLEXIBLE", null ],
    ["3","5","1","1","PNEUMATIC / AIR CYLINDER", null ],
    ["3","5","1","2","HYDRAULIC CYLINDER", null ],
    ["3","5","2","1","AIR PRESSURE REGULATOR", null ],
    ["3","5","2","2","PNEUMATIC LUBRICATOR", null ],
    ["3","6","1","1","PIPE", null ],
    ["3","6","1","2","TUBE", null ],
    ["3","6","2","1","PIPE ELBOW", null ],
    ["3","6","2","2","PIPE TEE", null ],
    ["3","6","2","3","PIPE REDUCER", null ],
    ["3","6","2","4","PIPE FLANGE", null ],
    ["3","6","2","5","PIPE NIPPLE", null ],
    ["3","6","2","6","PIPE SOCKET", null ],
    ["3","6","2","7","PIPE UNION", null ],
    ["3","6","2","8","HOSE / SELANG", null ],
    ["3","6","2","9","HOSE CLAMP", null ],
    ["3","6","2","A","HOSE COUPLING", null ],
    ["3","6","3","1","GATE VALVE", null ],
    ["3","6","3","2","GLOBE VALVE", null ],
    ["3","6","3","3","BALL VALVE", null ],
    ["3","6","3","4","BUTTERFLY VALVE", null ],
    ["3","6","3","5","CHECK VALVE", null ],
    ["3","6","3","6","CONTROL VALVE", null ],
    ["3","6","3","7","SOLENOID VALVE", null ],
    ["3","6","3","8","SAFETY VALVE", null ],
    ["3","6","3","9","RELIEF VALVE", null ],
    ["3","6","3","E","FOOT VALVE", null ],
    ["3","6","4","1","STEAM TRAP", null ],
    ["3","6","4","2","STRAINER", null ],
    ["3","6","4","3","SIGHT GLASS", null ],
    ["3","6","4","4","EXPANSION JOINT", null ],
    ["3","7","0","1","FILTER OLI", null ],
    ["3","7","0","3","FILTER UDARA", null ],
    ["3","7","3","1","FILTER ASSEMBLY", null ],
    ["3","7","3","2","FILTER ELEMENT / CARTRIDGE", null ],
    ["3","7","3","3","FUEL WATER SEPARATOR", null ],
    ["3","7","4","1","FILTER CLOTH", null ],
    ["3","7","4","2","WIRE SCREEN", null ],
    ["3","8","2","1","PRESSURE GAUGE / MANOMETER", null ],
    ["3","8","2","2","LEVEL GAUGE", null ],
    ["3","8","2","3","FLOW METER", null ],
    ["3","8","2","4","VALVE POSITIONER", null ],
    ["3","8","2","5","PROXIMITY SENSOR", null ],
    ["3","8","2","6","THERMOCOUPLE", null ],
    ["3","8","2","7","PRESSURE TRANSMITTER", null ],
    ["3","8","2","8","RECORDER", null ],
    ["3","8","2","9","LOAD CELL", null ],
    ["3","8","2","A","WEIGHING INDICATOR", null ],
    ["3","8","2","B","PH TRANSMITTER", null ],
    ["3","8","2","E","TACHOGENERATOR", null ],
    ["3","8","3","1","PROGRAMMABLE LOGIC CONTROLLER / PLC", null ],
    ["3","8","3","2","REMOTE TERMINAL UNIT", null ],
    ["3","8","3","3","CONTROL / AUTOMATION MODULE", null ],
    ["3","8","3","4","PLC CPU", null ],
    ["3","8","3","5","SPEED MONITOR", null ],
    ["3","8","4","1","PROCESS CALIBRATOR", null ],
    ["3","8","4","2","WEIGHING SCALE", null ],
    ["3","8","4","3","HART COMMUNICATOR", null ],
    ["3","8","4","4","MOISTURE METER", null ],
    ["3","8","4","5","DIGITAL MULTIMETER", null ],
    ["3","A","1","1","DEEP GROOVE", null ],
    ["3","A","1","2","ANGULAR CONTACT", null ],
    ["3","A","1","3","SELF ALIGNING", null ],
    ["3","A","1","4","THRUST", null ],
    ["3","A","2","1","CYLINDRICAL", null ],
    ["3","A","2","2","TAPERED", null ],
    ["3","A","2","3","SPHERICAL", null ],
    ["3","A","2","4","THRUST", null ],
    ["3","A","6","1","PILLOW BLOCK", null ],
    ["3","A","6","2","FLANGE", null ],
    ["3","A","6","3","TAKE-UP", null ],
    ["3","A","7","1","ECCENTRIC", null ],
    ["3","A","8","1","BEARING SLEEVE", null ],
    ["3","A","8","2","BEARING HOUSING", null ],
    ["3","A","8","3","BEARING SEAL", null ],
    ["3","A","8","4","BEARING CARTRIDGE", null ],
    ["3","A","8","5","BEARING RING / LOCATING RING", null ],
    ["5","1","3","1","HAND SPRAYER", null ],
    ["5","1","3","2","KNAPSACK SPRAYER", null ],
    ["5","1","3","3","POWER SPRAYER", null ],
    ["5","1","3","4","MIST BLOWER", null ],
    ["5","1","5","1","HAND TRACTOR", null ],
    ["5","1","5","2","FOUR WHEEL TRACTOR", null ],
    ["5","1","5","3","CULTIVATOR", null ],
    ["5","1","5","4","BODY / RANGKA (TRAKTOR)", null ],
    ["5","1","6","1","BRUSH CUTTER", null ],
    ["5","1","6","2","CHAINSAW", null ],
    ["5","1","6","3","HEDGE TRIMMER", null ],
    ["5","1","7","1","SELANG SEMPROT", null ],
    ["5","1","7","2","SELANG HISAP", null ],
    ["5","1","7","3","SELANG TEKAN", null ],
    ["6","2","0","1","BAHAN BAKAR PADAT (ARANG)", null ],
    ["6","2","0","2","BAHAN BAKAR CAIR (BENSIN/SOLAR)", null ],
    ["6","3","1","1","MINYAK PELUMAS (OIL)", null ],
    ["6","3","1","2","GEMUK (GREASE)", null ],
    ["6","4","0","1","KIMIA ASAM (ACID)", null ],
    ["6","4","0","2","KIMIA BASA (ALKALI)", null ],
    ["6","4","3","1","SACK / KARUNG", null ],
    ["6","4","3","2","PACKAGING FILM", null ],
    ["6","4","7","1","ADHESIVE", null ],
    ["6","4","7","2","SEALANT", null ],
    ["7","2","1","1","CONTINUOUS HIGH GRADE", null ],
    ["7","2","1","2","DISCONTINUOUS HIGH GRADE", null ],
    ["7","2","2","1","CONTINUOUS LOW GRADE", null ],
    ["7","4","1","1","Horizontal End Suction", null ],
    ["7","4","1","2","Slurry Pump", null ],
    ["7","4","1","3","Chokeless Pump", null ],
    ["7","4","1","4","Injection Water for Cooling Tower", null ],
    ["7","4","1","5","Vertical Sump", null ],
    ["7","4","1","6","Multistage", null ],
    ["3","8","3","6","HUMAN MACHINE INTERFACE (HMI)", null ],
    ["1","9","6","9","PREPARATION INDEX TESTER", null ],
    ["1","5","4","2","BARRIER GATE", null ],
    ["1","4","3","1","MANILA ROPE", null ],
    ["1","3","4","L","DRILL MACHINE", null ],
    ["3","5","2","3","GAS PRESSURE REGULATOR", null ],
    ["1","3","4","M","ALUMINIUM LADDER", null ],
    ["1","3","4","N","JIGSAW", null ],
    ["2","8","4","5","NH FUSE", null ],
    ["2","8","4","6","FUSE HOLDER", null ],
    ["3","8","4","6","POWER FACTOR METER", null ],
    ["3","8","4","7","VOLTMETER", null ],
    ["3","8","2","C","VIBRATION SENSOR", null ],
    ["3","8","2","D","TEMPERATURE SENSOR", null ],
    ["3","8","2","F","PRESSURE SENSOR", null ],
    ["1","3","4","O","MICROMETER", null ],
    ["1","9","5","F","FILTER PAPER", null ],
    ["1","9","7","B","MAGNETIC STIR BAR", null ],
    ["1","1","1","6","METAL PRIMER", null ],
    ["3","1","1","1","CRANE RAIL", null ],
    ["3","1","1","2","CRANE RAIL CLAMP", null ],
    ["3","1","1","3","CRANE ROPE GUIDE", null ],
    ["3","1","2","1","CONVEYOR BELT", null ],
    ["3","1","3","1","CANE CUTTER NOZZLE RING", null ],
    ["3","1","6","1","CENTRIFUGE SUN RING", null ],
    ["3","1","8","1","PUMP HOUSING", null ],
    ["3","1","8","2","PUMP IMPELLER", null ],
    ["3","1","G","1","PELLET MILL RING DIE", null ],
    ["1","3","4","P","ACRYLIC CUTTER", null ],
    ["1","2","C","1","CEMENT", null ],
    ["1","2","C","3","CONSTRUCTION AGGREGATE", null ],
    ["1","2","D","4","DOOR LOCK", null ],
    ["1","3","4","Q","GLUE GUN", null ],
    ["1","2","D","5","KEY", null ],
    ["1","2","A","D","METAL SHEET", null ],
    ["1","9","5","G","PH TEST PAPER", null ],
    ["3","6","4","5","PIPE CLAMP", null ],
    ["1","2","A","E","PLASTIC SHEET", null ],
    ["1","2","C","2","SAND", null ],
    ["2","3","8","9","SUSPENSION CLAMP", null ],
    ["2","3","8","8","TELEPHONE TERMINAL", null ],
    ["1","3","4","R","TILE CUTTER", null ],
    ["2","C","3","1","TRANSFORMER", null ],
    ["1","6","3","4","WELDING APRON", null ],
    ["1","6","3","5","WELDING FACE SHIELD", null ],
    ["1","9","5","H","ALKALINITY TEST KIT", null ],
    ["1","3","4","T","POWER PLANER", null ],
    ["1","3","4","S","TOOL KIT", null ],
    ["1","2","A","F","BARBED WIRE", null ],
    ["1","3","4","U","BRASS BRUSH", null ],
    ["1","3","4","V","CUTTING DISC", null ],
    ["3","8","4","8","DIAL INDICATOR", null ],
    ["1","9","5","I","DROPPER BOTTLE", null ],
    ["1","3","4","W","END MILL", null ],
    ["1","2","A","G","FELT SHEET", null ],
    ["1","2","A","H","FOAM SHEET", null ],
    ["2","8","4","7","FUSE", null ],
    ["1","2","D","7","GUTTER OUTLET", null ],
    ["1","2","D","6","HINGE", null ],
    ["1","2","D","8","INSECT SCREEN", null ],
    ["3","8","4","9","INSULATION TESTER", null ],
    ["1","9","5","J","LABORATORY SPATULA", null ],
    ["1","3","4","X","LATHE TOOL BIT", null ],
    ["1","3","4","Y","MAGNIFYING GLASS", null ],
    ["1","3","4","Z","OUTSIDE CALIPER", null ],
    ["3","6","2","B","PIPE PLUG", null ],
    ["1","4","3","2","PLASTIC ROPE", null ],
    ["1","2","A","I","PLYWOOD", null ],
    ["1","3","6","1","POWER ROUTER", null ],
    ["1","5","1","6","PRINTER INK", null ],
    ["1","2","D","9","GUTTER", null ],
    ["1","3","6","2","SEWING NEEDLE", null ],
    ["1","3","6","3","SOLDER SUCKER", null ],
    ["1","3","6","4","THREAD TAP", null ],
    ["1","9","5","K","WASH BOTTLE", null ],
    ["3","1","5","1","FIRE GRATE END BAR", null ],
    ["3","1","5","2","BOILER GRATE", null ],
    ["1","1","6","1","ABRASIVE PASTE", null ],
    ["6","4","4","1","ALUM", null ],
    ["6","4","5","1","CALCIUM HYPOCHLORITE", null ],
    ["1","2","D","A","CASTER WHEEL", null ],
    ["3","8","3","7","PLC BUS TERMINATOR", null ],
    ["3","8","3","8","PLC POWER SUPPLY", null ],
    ["1","2","D","B","DOOR BOLT / GRENDEL", null ],
    ["1","3","6","5","TRY SQUARE", null ],
    ["2","8","5","4","THERMAL OVERLOAD RELAY", null ],
    ["1","2","D","C","CORRUGATED ROOFING SHEET", null ],
    ["1","2","D","D","ROOF RIDGE / RIDGE CAP", null ],
    ["5","1","5","5","DISC PLOUGH", null ],
    ["6","4","3","3","STRAPPING BAND", null ],
    ["1","2","C","4","PAVING BLOCK", null ],
    ["1","5","4","3","RFID READER", null ],
    ["1","5","4","4","RFID SMART CARD", null ],
    ["1","9","7","C","FUME HOOD", null ],
    ["2","3","8","A","CABLE GLAND", null ],
    ["2","8","1","4","VARIABLE SPEED MOTOR", null ],
    ["2","8","1","5","VIBRATION MOTOR", null ],
    ["2","8","3","1","TIME RELAY / TIMER", null ],
    ["3","1","5","3","SUPERHEATER COIL", null ],
    ["3","1","5","4","SUPERHEATER HEADER", null ],
    ["3","1","5","5","BOILER HANDHOLE ASSEMBLY", null ],
    ["3","1","5","6","BOILER BAFFLE PLATE", null ],
    ["3","2","A","1","RUBBER SEAL / PROFILE", null ],
    ["3","2","A","2","RUBBER VALVE FLAP", null ],
    ["3","7","4","3","BACKING / DRAINAGE SCREEN", null ],
    ["3","8","3","9","PROCESS CONTROLLER / SINGLE LOOP CONTROLLER", null ],
    ["3","8","4","A","POWER METER", null ],
    ["3","8","2","G","PH SENSOR", null ],
    ["3","8","2","H","CONDUCTIVITY SENSOR", null ],
    ["3","8","2","I","CONDUCTIVITY TRANSMITTER", null ],
    ["3","8","2","J","POSITION TRANSMITTER", null ],
    ["3","8","2","K","ORIFICE PLATE", null ],
    ["6","4","5","2","ION EXCHANGE RESIN", null ],
    ["7","4","1","7","General / Unspecified Subtype", null ],
    ["2","1","1","4","LAMPU PIJAR / INCANDESCENT — FINISH UNSPECIFIED", null ],
    ["3","A","2","5","ROLLER BEARING — TYPE UNSPECIFIED", null ],
    ["3","2","5","1","HYDRAULIC SEAL — TYPE UNSPECIFIED", null ],
    ["1","1","1","7","CAT / COATING — GENERAL / SUBSTRATE & FINISH UNSPECIFIED", null ],
    ["2","8","4","8","CIRCUIT BREAKER — TYPE UNSPECIFIED", null ],
    ["3", "2", "5", "0", ""],
    ["3", "B", "2", "0", ""],
    ["7", "D", "2", "0", ""],
];

$turunan_sub_kategori = [
    ["1","1","1","1","1","ENAMEL / MENGKILAP", null ],
    ["1","1","1","1","2","FOOD GRADE", null ],
    ["1","1","1","1","3","TAHAN PANAS", null ],
    ["1","1","1","2","1","MATTE (DATAR/DOFF)", null ],
    ["1","1","1","2","2","EGGSHELL (SATIN)", null ],
    ["1","1","1","2","3","SEMI-GLOSS", null ],
    ["1","1","1","2","4","GLOSS", null ],
    ["1","1","1","3","1","MATTE (DATAR/DOFF)", null ],
    ["1","1","1","3","2","EGGSHELL (SATIN)", null ],
    ["1","1","1","3","3","SEMI-GLOSS", null ],
    ["1","1","1","3","4","GLOSS", null ],
    ["1","1","1","4","1","EPOXY", null ],
    ["1","1","1","4","2","POLYURETHANE (PU)", null ],
    ["1","1","1","4","3","ACRYLIC", null ],
    ["1","1","1","5","1","STANDART", null ],
    ["1","1","1","5","2","WATER PROOF", null ],
    ["1","1","1","5","3","STYRENE ACRYLIC (TAH", null ],
    ["1","1","1","5","4","ALKYD SYNTHETIC (TAH", null ],
    ["1","1","1","5","5","ZINC CHROMATE PRIMER", null ],
    ["1","1","2","1","1","BESI", null ],
    ["1","1","2","1","2","KAYU", null ],
    ["1","1","2","2","1","AKRILIK", null ],
    ["1","1","2","2","2","SEMEN PUTIH", null ],
    ["1","1","2","2","3","INSTAN", null ],
    ["1","1","2","3","1","BESI", null ],
    ["1","1","2","3","2","KAYU", null ],
    ["1","1","2","3","3","TEMBOK", null ],
    ["1","1","3","1","1","KERING", null ],
    ["1","1","3","1","2","BASAH", null ],
    ["1","1","3","1","3","ROLL/GULUNGAN", null ],
    ["1","1","3","2","1","THINNER A", null ],
    ["1","1","3","2","2","THINNER B (CAT SINTE", null ],
    ["1","1","3","2","3","THINNER MELAMINE (HI", null ],
    ["1","1","3","2","4","THINNER NC (PERABOT", null ],
    ["1","1","4","1","1","KUAS DATAR (FLAT BRU", null ],
    ["1","1","4","1","2","KUAS ROLL", null ],
    ["1","1","4","1","3","KUAS SUDUT (ANGLED B", null ],
    ["1","1","4","2","1","KAPI CAT (SCRAPER)", null ],
    ["1","1","4","2","2","KAPI DEMPUL", null ],
    ["1","1","4","2","3","KAPI PLASTIK", null ],
    ["1","1","4","3","1","SPRAYER ELEKTRIK", null ],
    ["1","1","4","3","2","SPRAYER KOMPRESOR", null ],
    ["1","1","4","3","3","SPRAYER MANUAL", null ],
    ["1","1","4","3","4","AEROSOL BERTEKANAN", null ],
    ["1","1","5","1","1","LEM PUTIH", null ],
    ["1","1","5","1","2","LEM EPOKSI", null ],
    ["1","1","5","1","3","LEM SUPER/KOREA", null ],
    ["1","1","5","1","4","LEM PANAS (HOT GLUE)", null ],
    ["1","1","5","2","1","ISOLASI LISTRIK", null ],
    ["1","1","5","2","2","ISOLASI TERMAL/PANAS", null ],
    ["1","2","B","1","1","INSULATION BOARD", null ],
    ["1","2","B","1","2","INSULATION BLANKET", null ],
    ["1","2","B","1","3","INSULATION WOOL", null ],
    ["1","2","B","1","4","INSULATION PIPE/TUBE", null ],
    ["1","2","B","2","1","REFRACTORY BRICK", null ],
    ["1","2","B","2","2","CASTABLE REFRACTORY", null ],
    ["1","2","B","2","3","REFRACTORY MORTAR", null ],
    ["1","3","4","7","1","HAND SAW", null ],
    ["1","3","4","7","2","SAW BLADE", null ],
    ["1","5","1","1","1","PULPEN", null ],
    ["1","5","1","1","2","PENSIL", null ],
    ["1","5","1","1","3","SPIDOL", null ],
    ["1","5","1","1","4","HIGHLIGHTER/STABILO", null ],
    ["1","5","1","1","5","PENGHAPUS", null ],
    ["1","5","1","1","6","CORRECTION TAPE/TIPE", null ],
    ["1","5","1","2","1","KERTAS POLOS", null ],
    ["1","5","1","2","2","KERTAS BERGARIS", null ],
    ["1","5","1","2","3","KARTON", null ],
    ["1","5","1","2","4","STOPMAP KERTAS", null ],
    ["1","5","1","2","5","SNELHECTER KERTAS", null ],
    ["1","5","1","2","6","BUKU TULIS", null ],
    ["1","5","1","2","7","AMPLOP", null ],
    ["1","5","1","2","8","STICKY NOTES", null ],
    ["1","5","1","2","9","KERTAS CETAKAN", null ],
    ["1","5","1","3","1","SAMPUL PLATIK", null ],
    ["1","5","1","3","2","STOPMAP PLASTIK", null ],
    ["1","5","1","3","3","SNELHECTER PLASTIK", null ],
    ["1","5","1","3","4","SHEET PROTECTOR", null ],
    ["1","5","1","4","1","DOCUMENT KEEPER", null ],
    ["1","5","1","4","2","ODNER", null ],
    ["1","5","1","4","3","BINDER", null ],
    ["1","5","1","4","4","BOX FILE", null ],
    ["1","5","1","5","1","STAPLES / ISINYA", null ],
    ["1","5","1","5","2","KLIP / PENJEPIT", null ],
    ["1","5","1","5","4","PENGGARIS", null ],
    ["1","5","1","5","5","LAKBAN/SELOTIB/DOUBL", null ],
    ["1","5","1","5","6","PERFORATOR/PELUBANG", null ],
    ["1","5","1","5","7","KALKULATOR", null ],
    ["1","5","2","1","1","MEJA RESEPSIONIS", null ],
    ["1","5","2","1","2","MEJA KERJA/TULIS", null ],
    ["1","5","2","1","3","MEJA KOMPUTER", null ],
    ["1","5","2","1","4","MEJA BILIK", null ],
    ["1","5","2","1","5","MEJA RAPAT", null ],
    ["1","5","2","1","6","MEJA EKSEKUTIF", null ],
    ["1","5","2","2","1","KURSI EKSEKUTIF", null ],
    ["1","5","2","2","2","KURSI STAF", null ],
    ["1","5","2","2","3","KURSI TAMU", null ],
    ["1","5","2","2","4","KURSI LIPAT", null ],
    ["1","5","2","2","5","KURSI JARING", null ],
    ["1","5","2","3","1","ARSIP", null ],
    ["1","5","2","3","2","FILLING CABINET", null ],
    ["1","5","2","3","3","LOKER", null ],
    ["1","5","2","3","4","BRANKAS", null ],
    ["1","5","2","3","5","MULTI FUNGSI", null ],
    ["1","5","2","4","1","RAK BESI", null ],
    ["1","5","2","4","2","RAK KAYU", null ],
    ["1","5","2","4","3","RAK PLASTIK", null ],
    ["1","5","3","1","1","DESKTOP", null ],
    ["1","5","3","1","2","LAPTOP", null ],
    ["1","5","3","1","3","KEYBOARD", null ],
    ["1","5","3","1","4","MOUSE", null ],
    ["1","5","3","1","5","JOISTICK", null ],
    ["1","5","3","1","6","PRINTER", null ],
    ["1","5","3","1","7","SCANNER", null ],
    ["1","5","3","1","8","MONITOR", null ],
    ["1","5","3","1","9","SERVER", null ],
    ["1","5","3","2","1","ACCES POINT", null ],
    ["1","5","3","2","2","SWITCH", null ],
    ["1","5","3","2","3","ROUTER", null ],
    ["1","5","3","2","4","FIREWALL", null ],
    ["1","5","3","2","5","MODEM", null ],
    ["1","5","3","3","1","HARDDISK", null ],
    ["1","5","3","3","2","FLASHDISK", null ],
    ["1","5","3","3","4","SWITCH HUB", null ],
    ["1","5","3","3","5","UPS", null ],
    ["1","5","3","3","6","KAMERA", null ],
    ["1","5","3","3","7","AUDIO", null ],
    ["1","5","3","3","8","ASESSORIS LAIN", null ],
    ["1","5","3","3","9","KVM SWITCH", null ],
    ["1","5","3","4","2","TWO-WAY RADIO / HANDY TALKY", null ],
    ["1","5","3","4","3","SPEAKER", null ],
    ["1","5","3","4","4","PROJECTOR", null ],
    ["1","5","3","4","5","PATCH PANEL", null ],
    ["1","5","3","4","6","HANDHELD GPS", null ],
    ["2","3","1","1","1","TEMBAGA (CU)", null ],
    ["2","3","1","1","2","ALUMINIUM (AL)", null ],
    ["2","3","8","2","1","TERMINAL BLOCK", null ],
    ["2","3","8","2","2","CABLE CONNECTOR", null ],
    ["2","8","1","1","1","LOW VOLTAGE (220/380V)", null ],
    ["2","8","1","1","2","MEDIUM VOLTAGE", null ],
    ["2","8","5","2","1","CAPACITOR", null ],
    ["2","8","5","2","2","CAPACITOR BANK", null ],
    ["2","A","2","1","1","HEAVY DUTY", null ],
    ["2","A","2","1","2","NORMAL DUTY", null ],
    ["2","B","1","4","1","RESISTOR", null ],
    ["2","B","1","4","2","POTENTIOMETER", null ],
    ["3","2","5","0","1","ROD SEAL", null ],
    ["3","2","5","0","2","PISTON SEAL", null ],
    ["3","2","5","0","3","WIPER / SCRAPER SEAL", null ],
    ["3","B","2","0","1","WELDING WIRE", null ],
    ["3","B","2","0","2","FILLER ROD", null ],
    ["6","3","1","1","1","APLIKASI MESIN / DIESEL", null ],
    ["6","3","1","1","2","APLIKASI HIDROLIK", null ],
    ["6","3","1","1","3","APLIKASI GEAR / TRANSMISI", null ],
    ["7","D","2","0","1","BLOWER", null ],
    ["7","D","2","0","2","INDUSTRIAL FAN", null ],
    ["1","5","3","4","7","LED DISPLAY", null ],
    ["1","5","3","4","8","TELEVISION", null ],
    ["3","8","2","8","1","RECORDER PEN CARTRIDGE", null ],
    ["1","2","B","1","5","INSULATION ROPE", null ],
    ["2","A","2","1","3","INVERTER VSD — GENERAL / DUTY UNSPECIFIED", null ],
    ["1","1","1","3","5","CAT TEMBOK — FINISH UNSPECIFIED", null ],
    ["2","3","8","2","3","ELECTRICAL CONNECTOR — TYPE UNSPECIFIED", null ],
];

// Ini masih pakai aturan digit lama, dimana nanti diubah saat function running di prosesAturanDigit()
$aturan_digit = [
    ["11111","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11112","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11113","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11121","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11122","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11123","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11124","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11131","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11132","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11133","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11134","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11141","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11142","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11143","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11151","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11152","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11153","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11154","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11155","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["11211","Jenis bahan","Warna","Kemasan","Basis bahan","Fungsi","Area aplikasi","Waktu kering","Standard","BRAND","MODEL"],
    ["11212","Jenis bahan","Warna","Kemasan","Basis bahan","Fungsi","Area aplikasi","Waktu kering","Standard","BRAND","MODEL"],
    ["11221","Jenis bahan","Warna","Kemasan","Basis bahan","Fungsi","Area aplikasi","Waktu kering","Standard","BRAND","MODEL"],
    ["11222","Jenis bahan","Warna","Kemasan","Basis bahan","Fungsi","Area aplikasi","Waktu kering","Standard","BRAND","MODEL"],
    ["11223","Jenis bahan","Warna","Kemasan","Basis bahan","Fungsi","Area aplikasi","Waktu kering","Standard","BRAND","MODEL"],
    ["11231","Jenis bahan","Warna","Kemasan","Basis bahan","Fungsi","Area aplikasi","Waktu kering","Standard","BRAND","MODEL"],
    ["11232","Jenis bahan","Warna","Kemasan","Basis bahan","Fungsi","Area aplikasi","Waktu kering","Standard","BRAND","MODEL"],
    ["11233","Jenis bahan","Warna","Kemasan","Basis bahan","Fungsi","Area aplikasi","Waktu kering","Standard","BRAND","MODEL"],
    ["11311","Jenis solvent","Grade","Kemasan","Kadar / konsentrasi","Aplikasi","Flash point","Compatibility","Standard","BRAND","MODEL"],
    ["11312","Jenis solvent","Grade","Kemasan","Kadar / konsentrasi","Aplikasi","Flash point","Compatibility","Standard","BRAND","MODEL"],
    ["11313","Jenis solvent","Grade","Kemasan","Kadar / konsentrasi","Aplikasi","Flash point","Compatibility","Standard","BRAND","MODEL"],
    ["11321","Jenis solvent","Grade","Kemasan","Kadar / konsentrasi","Aplikasi","Flash point","Compatibility","Standard","BRAND","MODEL"],
    ["11322","Jenis solvent","Grade","Kemasan","Kadar / konsentrasi","Aplikasi","Flash point","Compatibility","Standard","BRAND","MODEL"],
    ["11323","Jenis solvent","Grade","Kemasan","Kadar / konsentrasi","Aplikasi","Flash point","Compatibility","Standard","BRAND","MODEL"],
    ["11324","Jenis solvent","Grade","Kemasan","Kadar / konsentrasi","Aplikasi","Flash point","Compatibility","Standard","BRAND","MODEL"],
    ["11411","Jenis alat","Ukuran","Material gagang","Material bulu/roller","Lebar aplikasi","Tipe permukaan","Reusable/ disposable","Standard","BRAND","MODEL"],
    ["11412","Jenis alat","Ukuran","Material gagang","Material bulu/roller","Lebar aplikasi","Tipe permukaan","Reusable/ disposable","Standard","BRAND","MODEL"],
    ["11413","Jenis alat","Ukuran","Material gagang","Material bulu/roller","Lebar aplikasi","Tipe permukaan","Reusable/ disposable","Standard","BRAND","MODEL"],
    ["11421","Jenis Plastik","Ukuran","Ketebalan","Warna","Kapasitas","Bentuk","Kemasan","Standard","BRAND","MODEL"],
    ["11422","Jenis Plastik","Ukuran","Ketebalan","Warna","Kapasitas","Bentuk","Kemasan","Standard","BRAND","MODEL"],
    ["11423","Jenis Plastik","Ukuran","Ketebalan","Warna","Kapasitas","Bentuk","Kemasan","Standard","BRAND","MODEL"],
    ["11431","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11432","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11433","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11434","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11511","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11512","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11513","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11514","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11521","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11522","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11600","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11700","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["11800","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["12310","Jenis material","Ukuran","Tebal","Panjang","Grade","Finishing","Kadar air","Standard","BRAND","MODEL"],
    ["12320","Jenis material","Ukuran","Tebal","Panjang","Grade","Finishing","Kadar air","Standard","BRAND","MODEL"],
    ["12330","Jenis material","Ukuran","Tebal","Panjang","Grade","Finishing","Kadar air","Standard","BRAND","MODEL"],
    ["12340","Jenis material","Ukuran","Tebal","Panjang","Grade","Finishing","Kadar air","Standard","BRAND","MODEL"],
    ["12500","Jenis material","Ukuran","Tebal","Profil","Warna","Coating","Panjang","Standard","BRAND","MODEL"],
    ["12600","Product Type","Dimensions","Thickness","Material","Surface Finish","Color / Pattern","Grade / Strength","Standard","BRAND","MODEL"],
    ["12700","Finish Type","Material / Base","Color","Package Size","Coverage","Application Method","Application Area","Standard","BRAND","MODEL"],
    ["12800","Jenis kaca","Tebal","Panjang","Lebar","Warna / motif","Treatment","Aplikasi","Standard","BRAND","MODEL"],
    ["12A10","Material / grade","Thickness","Width","Length","Surface / finish","Form","Tolerance","Standard","BRAND","MODEL"],
    ["12A20","Material / grade","Diameter","Length","Surface / finish","Condition / temper","Tolerance","Weight / unit","Standard","BRAND","MODEL"],
    ["12A30","Material / grade","Width","Thickness","Length","Surface / finish","Condition","Tolerance","Standard","BRAND","MODEL"],
    ["12A40","Material / grade","Leg size","Thickness","Length","Equal / unequal","Surface / finish","Weight / unit","Standard","BRAND","MODEL"],
    ["12A50","Material / grade","Profile size","Web thickness","Flange thickness","Length","Surface / finish","Weight / unit","Standard","BRAND","MODEL"],
    ["12A60","Material / grade","Profile size","Web thickness","Flange thickness","Length","Surface / finish","Weight / unit","Standard","BRAND","MODEL"],
    ["12A70","Material / grade","Section shape","Outer size","Wall thickness","Length","Surface / finish","Weight / unit","Standard","BRAND","MODEL"],
    ["12A80","Material / grade","Diameter","Length","Deformation type","Strength grade","Surface / coating","Weight / unit","Standard","BRAND","MODEL"],
    ["12AA0","Material / grade","Side size","Length","Surface / finish","Condition","Tolerance","Weight / unit","Standard","BRAND","MODEL"],
    ["12AB0","Material / grade","Thickness","Width","Length / roll","Temper / hardness","Surface / finish","Weight / area","Standard","BRAND","MODEL"],
    ["12AC0","Material / grade","Diameter / gauge","Form","Length / coil weight","Temper / hardness","Surface / coating","Tensile strength","Standard","BRAND","MODEL"],
    ["12B11","Insulation material","Thickness","Width","Length","Density","Thermal conductivity","Max service temperature","Standard","BRAND","MODEL"],
    ["12B12","Insulation material","Thickness","Width","Roll length","Density","Thermal conductivity","Max service temperature","Standard","BRAND","MODEL"],
    ["12B13","Fiber / insulation material","Form","Density","Pack weight / volume","Thermal conductivity","Max service temperature","Chemical composition / grade","Standard","BRAND","MODEL"],
    ["12B14","Insulation material","Pipe nominal size / ID","Wall thickness","Length","Density","Thermal conductivity","Max service temperature","Standard","BRAND","MODEL"],
    ["12B21","Refractory type / grade","Dimensions","Al2O3 / composition","Bulk density","Cold crushing strength","Max service temperature","Apparent porosity","Standard","BRAND","MODEL"],
    ["12B22","Refractory type / grade","Al2O3 / composition","Aggregate size","Bulk density","Cold crushing strength","Max service temperature","Installation / setting type","Standard","BRAND","MODEL"],
    ["12B23","Refractory type / grade","Al2O3 / composition","Grain size","Bond type","Working consistency","Max service temperature","Pack weight","Standard","BRAND","MODEL"],
    ["12D20","Plug type","Nominal diameter","Length","Screw size compatibility","Base material","Substrate / application","Load rating","Standard","BRAND","MODEL"],
    ["12D30","Lock type","Body width","Shackle diameter","Shackle clearance","Body material","Shackle material","Keying / combination type","Standard","BRAND","MODEL"],
    ["13300","Jenis APD","Ukuran","Material","Protection rating","Warna","Aplikasi","Standard / sertifikasi","Masa pakai","BRAND","MODEL"],
    ["13320","Jenis APD","Ukuran","Material","Protection rating","Warna","Aplikasi","Standard / sertifikasi","Masa pakai","BRAND","MODEL"],
    ["13410","Bit type","Diameter","Length","Shank type","Material","Point angle","Coating","Standard","BRAND","MODEL"],
    ["13420","Wrench type","Size","Drive / opening type","Length","Material","Finish","Set / single","Standard","BRAND","MODEL"],
    ["13430","Socket type","Drive size","Socket size","Length / depth","Point profile","Material","Set / single","Standard","BRAND","MODEL"],
    ["13440","Pliers type","Length","Jaw type","Jaw capacity","Material","Handle / insulation","Cutting capacity","Standard","BRAND","MODEL"],
    ["13450","Hammer type","Head weight","Head material","Handle material","Handle length","Face type","Overall length","Standard","BRAND","MODEL"],
    ["13460","Expander type","Tube OD range","Tube material range","Expansion range","Drive type","Head / mandrel type","Set / single","Standard","BRAND","MODEL"],
    ["13471","Saw type","Blade length","Teeth / TPI","Blade material","Handle material","Cutting application","Overall length","Standard","BRAND","MODEL"],
    ["13472","Blade type","Diameter / length","Thickness","Bore / arbor","Teeth / TPI","Blade material","Cutting application","Standard","BRAND","MODEL"],
    ["13480","Puller type","Number of jaws","Reach","Spread / capacity","Force capacity","Drive type","Material","Standard","BRAND","MODEL"],
    ["13490","Tape length","Blade width","Graduation","Unit","Case material","Lock type","Accuracy class","Standard","BRAND","MODEL"],
    ["134A0","Chuck type","Capacity range","Mount / thread","Taper","Keyed / keyless","Material","Application","Standard","BRAND","MODEL"],
    ["134B0","Chisel type","Width","Length","Shank size","Material","Tip / edge type","Application","Standard","BRAND","MODEL"],
    ["134C0","File type","Cross section","Length","Cut grade","Teeth pattern","Material","Handle type","Standard","BRAND","MODEL"],
    ["134D0","Screwdriver type","Tip profile","Tip size","Shaft length","Shaft material","Handle type","Insulation rating","Standard","BRAND","MODEL"],
    ["134E0","Vise type","Jaw width","Jaw opening","Throat depth","Mount type","Body material","Swivel / fixed","Standard","BRAND","MODEL"],
    ["134F0","Jack type","Capacity","Lift range","Minimum height","Maximum height","Drive type","Base / body material","Standard","BRAND","MODEL"],
    ["134G0","Level type","Length","Number of vials","Vial orientation","Body material","Accuracy","Magnetic / nonmagnetic","Standard","BRAND","MODEL"],
    ["134H0","Caliper type","Measuring range","Resolution","Accuracy","Jaw type","Display / scale","Material","Standard","BRAND","MODEL"],
    ["134I0","Brush type","Wire material","Wire diameter","Brush size","Shape","Handle / arbor","Application","Standard","BRAND","MODEL"],
    ["134J0","Wheel type","Diameter","Thickness","Bore","Abrasive material","Grit","Max RPM","Standard","BRAND","MODEL"],
    ["134K0","Grinder type","Power","Voltage","Disc diameter","Noload speed","Spindle thread","Switch / speed control","Standard","BRAND","MODEL"],
    ["13510","Extinguisher type / agent","Capacity","Fire rating","Operating pressure","Cylinder material","Discharge range / time","Mounting / portability","Standard","BRAND","MODEL"],
    ["13520","Pillar type","Inlet size","Outlet size / count","Pressure rating","Body material","Connection type","Coating / finish","Standard","BRAND","MODEL"],
    ["13530","Box type","Dimensions","Material","Door / glazing type","Equipment capacity / layout","Mounting type","Coating / finish","Standard","BRAND","MODEL"],
    ["13540","Nozzle type","Inlet size / coupling","Outlet / orifice size","Flow pattern","Flow rate","Material","Working pressure","Standard","BRAND","MODEL"],
    ["14000","Product Type","Size / Dimensions","Capacity / Rating","Material / Grade","Variant / Specification","Application","Performance Class","Standard","BRAND","MODEL"],
    ["14100","Gas Type","Cylinder Capacity","Working Pressure","Cylinder Material","Valve Connection","Cylinder Size","Color / Identification","Standard","BRAND","MODEL"],
    ["14200","Material","Dimensi","Static Load","Dynamic Load","Rack Load","Entry Type","Berat","Standard","BRAND","MODEL"],
    ["15111","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15112","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15113","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15114","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15115","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15116","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15121","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15122","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15123","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15124","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15125","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15126","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15127","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15128","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15129","Tipe Karton","Dimensi","Ketebalan","Jumlah Ply","Kapasitas","Printing","Warna","Standard","BRAND","MODEL"],
    ["15131","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15132","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15133","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15134","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15141","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15142","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15143","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15144","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15151","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15152","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15154","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15155","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15156","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15157","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["15211","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15212","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15213","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15214","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15215","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15216","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15221","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15222","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15223","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15224","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15225","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15231","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15232","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15233","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15234","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15235","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15241","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15242","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15243","Jenis furniture","Panjang","Lebar","Tinggi","Material","Warna","Finishing","Kapasitas / jumlah laci","BRAND","MODEL"],
    ["15311","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15312","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15313","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15314","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15315","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15316","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15317","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15318","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15319","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15321","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15322","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15323","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15324","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15325","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15331","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15332","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15334","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15335","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15336","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15337","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15338","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15339","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15342","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15343","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15344","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15345","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15346","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["15410","Camera type","Resolution","Lens / focal length","Image sensor","Night vision / IR range","Network / video output","Power supply / PoE","Standard","BRAND","MODEL"],
    ["16110","Jenis kain","Lebar","Gramasi","Warna","Material","Motif","Finishing","Satuan","BRAND","MODEL"],
    ["16120","Jenis kain","Lebar","Gramasi","Warna","Material","Motif","Finishing","Satuan","BRAND","MODEL"],
    ["16130","Jenis kain","Lebar","Gramasi","Warna","Material","Motif","Finishing","Satuan","BRAND","MODEL"],
    ["16210","Jenis pakaian","Ukuran","Warna","Material","Model","Gender / unisex","Aplikasi","Standard","BRAND","MODEL"],
    ["16220","Jenis pakaian","Ukuran","Warna","Material","Model","Gender / unisex","Aplikasi","Standard","BRAND","MODEL"],
    ["16230","Jenis pakaian","Ukuran","Warna","Material","Model","Gender / unisex","Aplikasi","Standard","BRAND","MODEL"],
    ["16310","Mask type","Protection / filtration class","Layer count","Size","Material","Earloop / tie type","Sterile / nonsterile","Standard","BRAND","MODEL"],
    ["16320","Glove type / application","Size","Material","Thickness","Length","Coating / lining","Protection rating","Standard","BRAND","MODEL"],
    ["16330","Lens type","Lens material","Lens shade / tint","Frame material","Ventilation type","Antifog / antiscratch","Protection rating","Standard","BRAND","MODEL"],
    ["18000","Product Type","Size / Dimensions","Capacity / Rating","Material / Grade","Variant / Specification","Application","Performance Class","Standard","BRAND","MODEL"],
    ["18100","Cooling Capacity","Power","Voltage","Refrigerant","Air Flow","Unit Type","Energy Rating","Standard","BRAND","MODEL"],
    ["19310","Labware Type","Capacity / Size","Graduation / Range","Material","Accuracy / Class","Connection / Joint","Application","Standard","BRAND","MODEL"],
    ["19410","Labware Type","Capacity / Size","Graduation / Range","Material","Accuracy / Class","Connection / Joint","Application","Standard","BRAND","MODEL"],
    ["19510","Capacity","Graduation","Material","Form / shape","Spout type","Temperature resistance","Accuracy / class","Standard","BRAND","MODEL"],
    ["19520","Capacity","Graduation","Material","Base type","Height","Temperature resistance","Accuracy / class","Standard","BRAND","MODEL"],
    ["19530","Pipette type","Capacity / range","Graduation","Material","Accuracy / class","Tip / outlet type","Sterile / nonsterile","Standard","BRAND","MODEL"],
    ["19540","Capacity","Graduation","Material","Neck / joint size","Stopper / closure","Temperature resistance","Accuracy / class","Standard","BRAND","MODEL"],
    ["19550","Capacity","Tolerance / accuracy","Material","Neck / joint size","Stopper / closure","Calibration temperature","Class","Standard","BRAND","MODEL"],
    ["19560","Capacity","Diameter","Length","Material","Rim type","Closure / cap","Temperature resistance","Standard","BRAND","MODEL"],
    ["19570","Capacity","Material","Sidearm diameter","Neck / stopper size","Wall thickness","Vacuum rating","Temperature resistance","Standard","BRAND","MODEL"],
    ["19580","Cuvette type","Optical path length","Volume","Material","Wavelength range","Window type","Dimensions","Standard","BRAND","MODEL"],
    ["19590","Diameter","Thickness","Material","Edge type","Temperature resistance","Chemical resistance","Application","Standard","BRAND","MODEL"],
    ["195A0","Funnel type","Top diameter","Stem diameter","Stem length","Material","Capacity","Filter compatibility","Standard","BRAND","MODEL"],
    ["195B0","Diameter","Height","Material","Compartment type","Sterile / nonsterile","Vent type","Pack quantity","Standard","BRAND","MODEL"],
    ["195C0","Mortar capacity","Mortar diameter","Pestle length","Material","Surface finish","Shape","Chemical resistance","Standard","BRAND","MODEL"],
    ["195D0","Tray type","Length","Width","Depth","Material","Capacity / load","Chemical resistance","Standard","BRAND","MODEL"],
    ["195E0","Condenser type","Length","Joint size","Jacket diameter","Material","Hose connection","Cooling surface / area","Standard","BRAND","MODEL"],
    ["19610","Thermometer type","Temperature range","Resolution","Accuracy","Probe / sensor type","Probe length / size","Display / scale","Standard","BRAND","MODEL"],
    ["19620","Refractometer type","Measurement scale","Measurement range","Resolution","Accuracy","Temperature compensation","Sample volume","Standard","BRAND","MODEL"],
    ["19630","pH range","Resolution","Accuracy","Electrode type","Temperature compensation","Calibration points","Display / output","Standard","BRAND","MODEL"],
    ["19640","TDS range","Resolution","Accuracy","Conductivity / TDS factor","Temperature compensation","Probe type","Display / output","Standard","BRAND","MODEL"],
    ["19650","Turbidity range","Resolution","Accuracy","Measurement method / light source","Sample cell size","Calibration method","Display / output","Standard","BRAND","MODEL"],
    ["19660","Hydrometer type","Measurement scale","Measurement range","Graduation","Reference temperature","Material","Length","Standard","BRAND","MODEL"],
    ["19670","Capacity","Moisture range","Readability / resolution","Heating method","Temperature range","Sample pan size","Power supply","Standard","BRAND","MODEL"],
    ["19680","Microscope type","Magnification range","Objective lenses","Eyepiece","Illumination","Stage type / size","Optical system","Standard","BRAND","MODEL"],
    ["19710","Sieve diameter","Sieve capacity / count","Shaking mode","Speed / frequency","Timer range","Amplitude","Power supply","Standard","BRAND","MODEL"],
    ["19720","Distillation capacity","Output rate","Heater power","Feed water requirement","Product water quality","Material","Power supply","Standard","BRAND","MODEL"],
    ["19730","Chamber capacity","Sterilization temperature","Operating pressure","Temperature range","Cycle / timer","Chamber material","Power supply","Standard","BRAND","MODEL"],
    ["19740","Chamber capacity","Temperature range","Temperature accuracy","Temperature uniformity","Heater power","Chamber material","Power supply","Standard","BRAND","MODEL"],
    ["19750","Chamber capacity","Temperature range","Temperature accuracy","Temperature uniformity","Control type","Chamber material","Power supply","Standard","BRAND","MODEL"],
    ["19760","Cabinet class / type","Work area size","Airflow velocity","Filter type / efficiency","Cleanliness class","Blower power","Power supply","Standard","BRAND","MODEL"],
    ["19770","Reactor capacity / positions","Temperature range","Temperature accuracy","Digestion temperature","Timer range","Vial size","Power supply","Standard","BRAND","MODEL"],
    ["19780","Titration mode","Burette volume","Dosing resolution","Measurement input","Accuracy","Electrode compatibility","Power supply","Standard","BRAND","MODEL"],
    ["19790","Stirring capacity","Speed range","Top plate size","Top plate material","Temperature range","Control type","Power supply","Standard","BRAND","MODEL"],
    ["197A0","Well / chamber diameter","Sterilization temperature","Heating time","Temperature control","Bead capacity","Body / chamber material","Power supply","Standard","BRAND","MODEL"],
    ["21110","Daya (Watt)","Tegangan","Tipe Dudukan (Base)","Bentuk Bohlam","Warna Cahaya","Umur Pakai","Material Bohlam","Standard","BRAND","MODEL"],
    ["21120","Daya (Watt)","Tegangan","Tipe Dudukan (Base)","Bentuk Bohlam","Warna Cahaya","Umur Pakai","Material Bohlam","Standard","BRAND","MODEL"],
    ["21130","Daya (Watt)","Tegangan","Tipe Dudukan (Base)","Bentuk Bohlam","Warna Cahaya","Umur Pakai","Material Bohlam","Standard","BRAND","MODEL"],
    ["21210","Daya","Panjang","Diameter Tabung","Warna Cahaya","Color Temperature","Luminous Flux","Tegangan","Standard","BRAND","MODEL"],
    ["21220","Daya","Panjang","Diameter Tabung","Warna Cahaya","Color Temperature","Luminous Flux","Tegangan","Standard","BRAND","MODEL"],
    ["21230","Daya","Panjang","Diameter Tabung","Warna Cahaya","Color Temperature","Luminous Flux","Tegangan","Standard","BRAND","MODEL"],
    ["21300","Daya","Tegangan","Tipe Dudukan","Warna Cahaya","Beam Angle","Umur Pakai","Material","Standard","BRAND","MODEL"],
    ["21410","Power (W)","Voltage","Lamp base","Luminous flux","Color temperature","Beam angle","IP rating","Standard","BRAND","MODEL"],
    ["21420","Power (W)","Voltage","Tube length","Lamp base","Luminous flux","Color temperature","Tube diameter","Standard","BRAND","MODEL"],
    ["21430","Power (W)","Voltage","Cutout diameter","Luminous flux","Color temperature","Beam angle","IP rating","Standard","BRAND","MODEL"],
    ["21440","Power (W)","Voltage","Lamp / fixture size","Luminous flux","Color temperature","Beam angle","Mounting type","Standard","BRAND","MODEL"],
    ["21450","Power (W)","Voltage","Panel dimensions","Luminous flux","Color temperature","Mounting type","IP rating","Standard","BRAND","MODEL"],
    ["21510","Daya","Tegangan","Jenis Lampu","Warna Cahaya","Luminous Flux","Ballast Type","Umur Pakai","Standard","BRAND","MODEL"],
    ["21520","Daya","Tegangan","Jenis Lampu","Warna Cahaya","Luminous Flux","Ballast Type","Umur Pakai","Standard","BRAND","MODEL"],
    ["21530","Daya","Tegangan","Jenis Lampu","Warna Cahaya","Luminous Flux","Ballast Type","Umur Pakai","Standard","BRAND","MODEL"],
    ["21540","Daya","Tegangan","Jenis Lampu","Warna Cahaya","Luminous Flux","Ballast Type","Umur Pakai","Standard","BRAND","MODEL"],
    ["21600","Lamp / Fixture Type","Power","Voltage","Lamp Base / Fitting","Light Output","Color Temperature","IP Rating","Standard","BRAND","MODEL"],
    ["21700","Lamp / Fixture Type","Power","Voltage","Lamp Base / Fitting","Light Output","Color Temperature","IP Rating","Standard","BRAND","MODEL"],
    ["22110","Lamp holder / base type","Rated voltage","Rated current / power","Body material","Suspension / cord entry","Terminal type","Color / finish","Standard","BRAND","MODEL"],
    ["22120","Lamp holder / string type","Rated voltage","Rated current / power","Body material","Cable / cord interface","Terminal / connection type","Weather / IP rating","Standard","BRAND","MODEL"],
    ["22130","Bayonet base type","Rated voltage","Rated current / power","Body material","Suspension / cord entry","Terminal type","Color / finish","Standard","BRAND","MODEL"],
    ["22210","Lamp holder / base type","Rated voltage","Rated current / power","Body shape","Body material","Mounting hole pattern","Color / finish","Standard","BRAND","MODEL"],
    ["22220","Lamp holder / base type","Rated voltage","Rated current / power","Body dimensions","Body material","Mounting hole pattern","Color / finish","Standard","BRAND","MODEL"],
    ["22230","Lamp holder / base type","Rated voltage","Rated current / power","Body geometry","Body material","Mounting hole pattern","Color / finish","Standard","BRAND","MODEL"],
    ["22310","Lamp holder / base type","Plug type","Rated voltage","Rated current / power","Body material","Contact / terminal type","Color / finish","Standard","BRAND","MODEL"],
    ["22320","Lamp holder / base type","Plug / adapter configuration","Rated voltage","Rated current / power","Body material","Contact / terminal type","Additional outlet / function","Standard","BRAND","MODEL"],
    ["22330","Lamp holder / base type","Plug type","Rated voltage","Rated current / power","Flexible neck / extension length","Body material","Contact / terminal type","Standard","BRAND","MODEL"],
    ["23111","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23112","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23120","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23130","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23210","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23220","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23230","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23240","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23250","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23310","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23320","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23330","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23340","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23350","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23430","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23440","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23510","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23520","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23530","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23550","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23560","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23600","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23700","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23710","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23810","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23821","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23822","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23830","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23840","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23850","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23860","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23870","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["25100","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["25200","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["25300","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["25400","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["25500","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["25600","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["25700","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["25800","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["25900","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["26100","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["26210","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["26220","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["26230","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["26240","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["26250","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["26300","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["26400","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["26500","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["28111","Daya","Tegangan","Arus","Kecepatan (RPM)","Frekuensi","Frame","IP Rating","Efficiency Class","BRAND","MODEL"],
    ["28112","Daya","Tegangan","Arus","Kecepatan (RPM)","Frekuensi","Frame","IP Rating","Efficiency Class","BRAND","MODEL"],
    ["28120","Daya","Tegangan","Arus","Kecepatan (RPM)","Frekuensi","Frame","IP Rating","Efficiency Class","BRAND","MODEL"],
    ["28130","Daya","Tegangan","Arus","Kecepatan (RPM)","Frekuensi","Frame","IP Rating","Efficiency Class","BRAND","MODEL"],
    ["28200","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["28210","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["28300","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["28410","Rated Current","Rated Voltage","Breaking Capacity","Number of Pole","Trip Characteristic","Mounting Type","IP Rating","Standard","BRAND","MODEL"],
    ["28420","Rated Current","Rated Voltage","Breaking Capacity","Number of Pole","Trip Characteristic","Mounting Type","IP Rating","Standard","BRAND","MODEL"],
    ["28430","Rated Current","Rated Voltage","Breaking Capacity","Number of Pole","Trip Characteristic","Mounting Type","IP Rating","Standard","BRAND","MODEL"],
    ["28440","Rated Current","Rated Voltage","Breaking Capacity","Number of Pole","Trip Characteristic","Mounting Type","IP Rating","Standard","BRAND","MODEL"],
    ["28521","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["28522","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["28530","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["28600","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["2A211","Kapasitas","Input Voltage","Output Voltage","Output Current","Frekuensi Output","Control Method","IP Rating","Standard","BRAND","MODEL"],
    ["2A212","Kapasitas","Input Voltage","Output Voltage","Output Current","Frekuensi Output","Control Method","IP Rating","Standard","BRAND","MODEL"],
    ["2A220","Kapasitas","Input Voltage","Output Voltage","Output Current","Frekuensi Output","Control Method","IP Rating","Standard","BRAND","MODEL"],
    ["2A310","Input voltage","Input frequency","Output voltage","Output current / power","Connector type","Polarity","Efficiency / protection","Standard","BRAND","MODEL"],
    ["2A320","Battery chemistry","Battery voltage","Charging current","Input voltage","Charging stages / mode","Connector / terminal","Protection features","Standard","BRAND","MODEL"],
    ["2A330","Output voltage range","Output current range","Output power","Input voltage","Regulation / ripple","Number of channels","Protection features","Standard","BRAND","MODEL"],
    ["2A410","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["2B110","Diode type","Reverse voltage","Forward current","Forward voltage","Recovery / switching characteristic","Package type","Polarity / configuration","Standard","BRAND","MODEL"],
    ["2B120","Transistor type","Voltage rating","Current rating","Power dissipation","Gain / switching characteristic","Package type","Polarity / channel","Standard","BRAND","MODEL"],
    ["2B130","Varistor type","Varistor voltage","Max continuous voltage","Clamping voltage","Surge current","Energy rating","Package / disc size","Standard","BRAND","MODEL"],
    ["2B141","Resistance","Tolerance","Power rating","Temperature coefficient","Resistor type","Package / dimensions","Max working voltage","Standard","BRAND","MODEL"],
    ["2B142","Resistance range","Power rating","Taper / law","Shaft / adjustment type","Number of turns","Mounting type","Terminal configuration","Standard","BRAND","MODEL"],
    ["2C110","Instrument Type","Measured Parameter","Range","Accuracy / Class","Output Signal","Power Supply","Connection / Mounting","Standard","BRAND","MODEL"],
    ["2C210","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["2D100","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["2D200","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["2E100","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["2E200","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["2E300","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["2E400","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["31E10","Bucket type","Capacity / volume","Width","Projection / depth","Material","Thickness","Mounting hole pattern","Standard","BRAND","MODEL"],
    ["31E20","Shaft function / position","Diameter","Length","Material / grade","Bearing seat diameter","Keyway size","Surface / heat treatment","Standard","BRAND","MODEL"],
    ["31E30","Wheel type / position","Diameter","Face width","Bore / shaft size","Material","Lagging / surface","Hub / keyway configuration","Standard","BRAND","MODEL"],
    ["31E40","Belt type","Width","Thickness","Ply count","Tensile rating","Cover material / grade","Length","Standard","BRAND","MODEL"],
    ["32040","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["32100","Shaft Diameter","Housing Diameter","Width","Seal Type","Material","Pressure Rating","Temperature Rating","Spring Material","BRAND","MODEL"],
    ["32200","Shaft Diameter","Pressure Rating","Temperature Rating","Face Material","Seat Material","Elastomer Material","Spring Material","Seal Arrangement","BRAND","MODEL"],
    ["32300","Nominal Size","Pressure Class","Thickness","Material","Temperature Rating","Gasket Standard","Facing Type","Reinforcement Material","BRAND","MODEL"],
    ["32501","Seal profile / type","Rod diameter","Housing / groove size","Material","Hardness","Pressure rating","Temperature range","Standard","BRAND","MODEL"],
    ["32502","Seal profile / type","Piston diameter","Housing / groove size","Material","Hardness","Pressure rating","Temperature range","Standard","BRAND","MODEL"],
    ["32503","Wiper type / profile","Rod diameter","Housing / groove size","Material","Hardness","Temperature range","Contaminant / duty type","Standard","BRAND","MODEL"],
    ["32700","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["32800","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["33040","ID","OD","Thickness","Type","Material","Hardness","Coating","Standard","BRAND","MODEL"],
    ["33100","Diameter","Length","Thread Type","Material","Strength Grade","Surface Finish / Coating","Standard","Head Type","BRAND","MODEL"],
    ["33200","Diameter","Thread Type","Material","Grade","Coating","Standard","Shape","Locking Type","BRAND","MODEL"],
    ["33300","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["33400","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["33500","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["33600","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["33700","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["34110","Shaft type / function","Diameter","Length","Material / grade","Keyway / spline","Bearing seat diameter","Surface / heat treatment","Standard","BRAND","MODEL"],
    ["34120","Flexible shaft type","Core diameter","Overall diameter","Length","Core / casing material","Minimum bend radius","End connection","Standard","BRAND","MODEL"],
    ["34200","Module","Number of Teeth","Outside Diameter","Face Width","Bore Diameter","Material","Heat Treatment","Tooth Profile / Pressure Angle","BRAND","MODEL"],
    ["34300","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["34400","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["34500","Chain Type","Pitch","Roller / Link Size","Width","Material / Grade","Strength","Application","Standard","BRAND","MODEL"],
    ["34700","Coupling Type","Bore Size","Outer Diameter","Length","Material","Torque Rating","Speed Rating","Standard","BRAND","MODEL"],
    ["34800","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["34900","Coupling Type","Bore Size","Outer Diameter","Length","Material","Torque Rating","Speed Rating","Standard","BRAND","MODEL"],
    ["34D00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["34E00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["34F00","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["34G00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["34I00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["35000","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["35110","Cylinder type","Bore diameter","Stroke","Rod diameter","Working pressure","Mounting type","Port size","Standard","BRAND","MODEL"],
    ["35120","Cylinder type","Bore diameter","Stroke","Rod diameter","Working pressure","Mounting type","Port size","Standard","BRAND","MODEL"],
    ["35210","Regulator type","Port size","Inlet pressure range","Outlet pressure range","Flow capacity","Body material","Gauge / relieving option","Standard","BRAND","MODEL"],
    ["35220","Lubricator type","Port size","Flow range","Bowl capacity","Working pressure","Lubricant type","Bowl / body material","Standard","BRAND","MODEL"],
    ["36110","Nominal pipe size","Outside diameter","Schedule / wall thickness","Length","Material / grade","End type","Pressure rating","Standard","BRAND","MODEL"],
    ["36120","Outside diameter","Wall thickness","Length","Material / grade","Tube type / service","Temper / condition","Pressure rating","Standard","BRAND","MODEL"],
    ["36210","Nominal size","Angle","Schedule / wall thickness","Connection type","Material / grade","Pressure class","Radius type","Standard","BRAND","MODEL"],
    ["36220","Nominal size","Branch size","Schedule / wall thickness","Connection type","Material / grade","Pressure class","Reducing / equal","Standard","BRAND","MODEL"],
    ["36230","Large end size","Small end size","Reducer type","Schedule / wall thickness","Connection type","Material / grade","Pressure class","Standard","BRAND","MODEL"],
    ["36240","Nominal size","Flange type","Pressure class","Facing type","Bore / schedule","Material / grade","Bolt pattern","Standard","BRAND","MODEL"],
    ["36250","Nominal size","Length","Thread type","Thread size / pitch","Material / grade","Schedule / wall thickness","End configuration","Standard","BRAND","MODEL"],
    ["36260","Nominal size","Socket type","Connection type","Pressure class","Material / grade","Length","Schedule / rating","Standard","BRAND","MODEL"],
    ["36270","Nominal size","Union type","Connection type","Pressure class","Material / grade","Seat / seal material","Schedule / rating","Standard","BRAND","MODEL"],
    ["36280","Hose type","Inside diameter","Length","Working pressure","Material","Reinforcement","Temperature range","Standard","BRAND","MODEL"],
    ["36290","Clamp type","Diameter range","Band width","Band material","Screw / bolt material","Fastening type","Pack quantity","Standard","BRAND","MODEL"],
    ["362A0","Coupling type","Hose size","Connection size / type","Material / grade","Pressure rating","Seal material","Locking mechanism","Standard","BRAND","MODEL"],
    ["36310","Size","Pressure Class","Body Material","Wedge Material","Seat Material","Stem Material","End Connection","Operation Type","BRAND","MODEL"],
    ["36320","Size","Pressure Class","Body Material","Disc Material","Seat Material","Stem Material","End Connection","Flow Direction","BRAND","MODEL"],
    ["36330","Size","Pressure Class","Body Material","Ball Material","Seat Material","End Connection","Bore Type","Operation Type","BRAND","MODEL"],
    ["36340","Size","Pressure Rating","Body Material","Disc Material","Seat Material","End Connection","Disc Type","Actuator Type","BRAND","MODEL"],
    ["36350","Size","Pressure Class","Body Material","Disc Material","Seat Material","End Connection","Check Type","Installation Position","BRAND","MODEL"],
    ["36360","Nominal size","Valve body type","Pressure class","End connection","Body / trim material","Flow characteristic / Cv","Actuator type","Standard","BRAND","MODEL"],
    ["36370","Nominal size","Valve configuration","Pressure rating","End connection","Body / seal material","Coil voltage","Function / port type","Standard","BRAND","MODEL"],
    ["36380","Nominal size","Set pressure","Pressure class","End connection","Body / trim material","Orifice / capacity","Service medium","Standard","BRAND","MODEL"],
    ["36390","Nominal size","Set / relief pressure","Pressure class","End connection","Body / trim material","Relieving capacity","Service medium","Standard","BRAND","MODEL"],
    ["363E0","Nominal size","Pressure rating","End connection","Body material","Screen / strainer material","Seat / seal material","Flow capacity","Standard","BRAND","MODEL"],
    ["36410","Trap type","Nominal size","Pressure rating","End connection","Body material","Operating temperature","Discharge capacity","Standard","BRAND","MODEL"],
    ["36420","Strainer type","Nominal size","Pressure class","End connection","Body material","Screen mesh / perforation","Screen material","Standard","BRAND","MODEL"],
    ["36430","Sight glass type","Nominal size","Pressure rating","End connection","Body material","Glass material","Temperature rating","Standard","BRAND","MODEL"],
    ["36440","Joint type","Nominal size","Length","Movement / expansion range","Pressure rating","Bellows / body material","End connection","Standard","BRAND","MODEL"],
    ["37010","Filter type","Compatible engine / equipment","Thread / connection","Outer diameter","Length / height","Filtration rating","Bypass / antidrainback feature","Standard","BRAND","MODEL"],
    ["37030","Filter type","Compatible engine / equipment","Element dimensions","Air flow capacity","Filtration efficiency","Filter media","Seal / endcap type","Standard","BRAND","MODEL"],
    ["37310","Filter type","Media / fluid","Flow capacity","Filtration rating","Connection size / type","Working pressure","Housing material","Standard","BRAND","MODEL"],
    ["37320","Element type","Compatible filter / housing","Filtration rating","Dimensions","Filter media","Seal material","Flow / collapse rating","Standard","BRAND","MODEL"],
    ["37330","Separator type","Fuel / fluid type","Flow capacity","Filtration rating","Connection size","Water bowl / drain type","Working pressure","Standard","BRAND","MODEL"],
    ["37410","Cloth type","Material / fiber","Mesh / permeability","Width","Length","Basis weight / thickness","Temperature / chemical rating","Standard","BRAND","MODEL"],
    ["37420","Screen type","Mesh size","Wire diameter","Width","Length","Wire material","Weave type","Standard","BRAND","MODEL"],
    ["38210","Pressure range","Pressure unit","Connection size / type","Dial size","Accuracy class","Wetted material","Mounting / case type","Standard","BRAND","MODEL"],
    ["38220","Gauge type","Measuring range","Connection / mounting","Process medium","Material","Accuracy / resolution","Display / indication","Standard","BRAND","MODEL"],
    ["38230","Flow meter type","Flow range","Line size","Connection type","Process medium","Output signal","Accuracy","Standard","BRAND","MODEL"],
    ["38240","Positioner type","Input signal","Output / actuator type","Supply pressure","Communication protocol","Mounting","Enclosure / IP rating","Standard","BRAND","MODEL"],
    ["38250","Sensor principle","Sensing distance","Supply voltage","Output type","Target material","Connection","Housing / IP rating","Standard","BRAND","MODEL"],
    ["38260","Thermocouple type","Temperature range","Probe diameter","Probe length","Junction type","Sheath material","Connection / head type","Standard","BRAND","MODEL"],
    ["38270","Pressure range","Pressure type","Process connection","Output signal","Supply voltage","Accuracy","Wetted material","Standard","BRAND","MODEL"],
    ["38280","Recorder type","Input type","Number of channels","Recording range","Chart / paper size","Supply voltage","Communication / output","Standard","BRAND","MODEL"],
    ["38290","Load capacity","Output sensitivity","Accuracy class","Excitation voltage","Material","Mounting type","Cable / connection","Standard","BRAND","MODEL"],
    ["382A0","Input type","Display range","Resolution","Number of channels","Supply voltage","Output / communication","Panel / enclosure","Standard","BRAND","MODEL"],
    ["382B0","pH range","Input / electrode type","Output signal","Supply voltage","Accuracy / resolution","Temperature compensation","Enclosure / mounting","Standard","BRAND","MODEL"],
    ["382E0","Output voltage / constant","Speed range","Shaft / coupling","Rotation direction","Mounting","Enclosure / IP rating","Temperature rating","Standard","BRAND","MODEL"],
    ["38310","PLC type / series","CPU / memory capacity","Digital I/O capacity","Analog I/O capacity","Communication ports / protocol","Programming interface","Supply voltage","Standard","BRAND","MODEL"],
    ["38320","RTU type / series","I/O capacity","Communication ports / protocol","Telemetry interface","Memory / logging capacity","Supply voltage","Environmental / IP rating","Standard","BRAND","MODEL"],
    ["38330","Card type / function","Compatible controller / series","Channel / I/O count","Signal type / range","Communication / bus interface","Supply voltage","Connector / terminal type","Standard","BRAND","MODEL"],
    ["38340","CPU series / type","Program memory","Data memory","Execution / scan performance","Communication ports / protocol","Expansion / bus interface","Supply voltage","Standard","BRAND","MODEL"],
    ["38350","Monitoring principle","Speed range","Input / sensor type","Setpoint / trip range","Output / relay type","Supply voltage","Mounting / enclosure","Standard","BRAND","MODEL"],
    ["38410","Calibrator type","Source / measure function","Signal range","Resolution","Accuracy","Loop power / supply","Communication protocol","Standard","BRAND","MODEL"],
    ["38420","Capacity","Readability / division","Accuracy class","Platform size","Display type","Power supply","Calibration type","Standard","BRAND","MODEL"],
    ["38430","HART version / protocol","Communication mode","Loop connection","Display / interface","Power supply","Hazardousarea rating","Environmental / IP rating","Standard","BRAND","MODEL"],
    ["38440","Measurement principle","Moisture range","Resolution","Accuracy","Material / commodity type","Probe / sensor type","Display / output","Standard","BRAND","MODEL"],
    ["38450","Measurement functions","Voltage range","Current range","Resistance range","Resolution / counts","Accuracy","Safety category","Standard","BRAND","MODEL"],
    ["3A110","Bearing Series","Bore Diameter (ID)","Outside Diameter (OD)","Width","Dynamic Load Rating","Clearance Class","Seal / Shield Type","Cage Material","BRAND","MODEL"],
    ["3A120","Series","Bore Diameter (ID)","Outside Diameter (OD)","Width","Bearing Type","Clearance","Seal Type","Material","BRAND","MODEL"],
    ["3A130","Series","Bore Diameter (ID)","Outside Diameter (OD)","Width","Bearing Type","Clearance","Seal Type","Material","BRAND","MODEL"],
    ["3A140","Bearing Series","Bore Diameter","Outside Diameter","Height","Static Load Rating","Load Direction","Cage Material","Material","BRAND","MODEL"],
    ["3A210","Bearing Series","Bore Diameter","Outside Diameter","Width","Dynamic Load Rating","Clearance Class","Roller Type","Cage Material","BRAND","MODEL"],
    ["3A220","Bearing designation / series","Bore diameter","Outer diameter","Width","Load direction","Clearance / precision class","Cage / material","Standard","BRAND","MODEL"],
    ["3A230","Bearing designation / series","Bore diameter","Outer diameter","Width","Number of rows","Clearance / precision class","Cage / material","Standard","BRAND","MODEL"],
    ["3A240","Bearing designation / series","Bore diameter","Outer diameter","Height / width","Load direction","Clearance / precision class","Cage / material","Standard","BRAND","MODEL"],
    ["3A300","Bearing Series","Bore Diameter","Outside Diameter","Width","Needle Type","Cage Type","Seal Type","Material","BRAND","MODEL"],
    ["3A400","Bearing Type","Bore Diameter","Outer Diameter","Width","Clearance","Seal / Shield","Load / Precision Class","Standard","BRAND","MODEL"],
    ["3A500","Bearing Type","Bore Diameter","Outer Diameter","Width","Clearance","Seal / Shield","Load / Precision Class","Standard","BRAND","MODEL"],
    ["3A610","Housing Series","Shaft Diameter","Housing Material","Bearing Insert Type","Mounting Hole Distance","Locking Method","Seal Type","Lubrication Type","BRAND","MODEL"],
    ["3A620","Housing Series","Shaft Diameter","Housing Material","Number of Bolt Hole","Mounting Dimension","Locking Method","Seal Type","Lubrication Type","BRAND","MODEL"],
    ["3A630","Bearing Type","Bore Diameter","Outer Diameter","Width","Clearance","Seal / Shield","Load / Precision Class","Standard","BRAND","MODEL"],
    ["3A710","Bearing Type","Bore Diameter","Outer Diameter","Width","Clearance","Seal / Shield","Load / Precision Class","Standard","BRAND","MODEL"],
    ["3A810","Sleeve type","Shaft diameter","Bearing bore compatibility","Length","Material","Fit / tolerance","Surface finish","Standard","BRAND","MODEL"],
    ["3A820","Housing type","Bearing series / size","Shaft diameter","Housing material","Mounting type","Seal arrangement","Lubrication provision","Standard","BRAND","MODEL"],
    ["3A830","Seal type","Bearing / shaft size","Inner diameter","Outer diameter","Width","Seal material","Lip / shield configuration","Standard","BRAND","MODEL"],
    ["3A840","Cartridge type","Bearing type / series","Shaft diameter","Housing diameter","Cartridge material","Seal arrangement","Lubrication provision","Standard","BRAND","MODEL"],
    ["3A850","Ring type","Bearing series / size","Ring diameter","Width / thickness","Material","Fit / tolerance","Application / location","Standard","BRAND","MODEL"],
    ["3B100","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3B201","Cross Section / Size","Number of Core","Voltage Rating","Conductor Material","Insulation Material","Temperature Rating","Length","Standard","BRAND","MODEL"],
    ["3B202","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3B300","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3B400","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3B500","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3C100","Cross Section / Size","Number of Core","Voltage Rating","Conductor Material","Insulation Material","Temperature Rating","Length","Standard","BRAND","MODEL"],
    ["3C200","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3D100","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3D200","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["3D300","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3D400","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3D500","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3D600","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3D700","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3D800","Labware Type","Capacity / Size","Graduation / Range","Material","Accuracy / Class","Connection / Joint","Application","Standard","BRAND","MODEL"],
    ["3E100","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["3E200","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["41100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["41200","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["42100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["43100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["44100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["45100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["46100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["47100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48200","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48300","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48400","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48500","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48600","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48700","Material","Kapasitas","Tipe Tutup","Diameter","Tinggi","Warna","UN Rating","Standard","BRAND","MODEL"],
    ["48800","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48900","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48A00","Labware Type","Capacity / Size","Graduation / Range","Material","Accuracy / Class","Connection / Joint","Application","Standard","BRAND","MODEL"],
    ["48B00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48C00","Labware Type","Capacity / Size","Graduation / Range","Material","Accuracy / Class","Connection / Joint","Application","Standard","BRAND","MODEL"],
    ["49100","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["49200","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["49300","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["51100","Jenis Alat","Ukuran","Material Kepala","Material Gagang","Panjang","Berat","Finishing","Standard","BRAND","MODEL"],
    ["51200","Jenis Alat","Lebar Kerja","Panjang","Material","Berat","Tipe Gagang","Finishing","Standard","BRAND","MODEL"],
    ["51310","Kapasitas Tangki","Tekanan Kerja","Material Tangki","Material Nozzle","Jenis Nozzle","Panjang Lance","Berat","Standard","BRAND","MODEL"],
    ["51320","Kapasitas Tangki","Tekanan Kerja","Material Tangki","Jenis Pompa","Jenis Nozzle","Tipe Harness","Berat","Standard","BRAND","MODEL"],
    ["51330","Kapasitas Semprot","Tekanan Kerja","Daya Mesin","Kapasitas Mesin","Material Pompa","Panjang Selang","Kapasitas Tangki","Standard","BRAND","MODEL"],
    ["51340","Kapasitas Tangki","Kapasitas Mesin","Kecepatan Udara","Jarak Semprot","Daya","Berat","Jenis Bahan Bakar","Standard","BRAND","MODEL"],
    ["51400","Kapasitas","Head","Daya","Diameter Inlet","Diameter Outlet","Jenis Penggerak","Material Housing","Standard","BRAND","MODEL"],
    ["51510","Daya Mesin","Jenis Mesin","Bahan Bakar","Lebar Kerja","Jumlah Gigi","Berat","Starter","Standard","BRAND","MODEL"],
    ["51520","Daya Mesin","Kapasitas Mesin","Sistem Penggerak","PTO","Three Point Hitch","Transmisi","Berat","Standard","BRAND","MODEL"],
    ["51530","Daya Mesin","Lebar Kerja","Kedalaman Kerja","Jumlah Pisau","Kapasitas Mesin","Bahan Bakar","Berat","Standard","BRAND","MODEL"],
    ["51540","Jenis Rangka","Material","Dimensi","Kapasitas Beban","Finishing","Metode Pemasangan","Berat","Standard","BRAND","MODEL"],
    ["51610","Kapasitas Mesin","Daya","Diameter Potong","Jenis Pisau","Bahan Bakar","Berat","Shaft Type","Standard","BRAND","MODEL"],
    ["51620","Chain Type","Pitch","Roller / Link Size","Width","Material / Grade","Strength","Application","Standard","BRAND","MODEL"],
    ["51630","Panjang Blade","Daya","Kapasitas Mesin","Jarak Gigi Pisau","Kecepatan Potong","Berat","Bahan Bakar / Listrik","Standard","BRAND","MODEL"],
    ["51710","Diameter Dalam","Panjang","Tekanan Kerja","Material","Connector","Temperature Rating","Warna","Standard","BRAND","MODEL"],
    ["51720","Diameter Dalam","Panjang","Vacuum Rating","Material","Reinforcement","Connector","Temperature Rating","Standard","BRAND","MODEL"],
    ["51730","Diameter Dalam","Panjang","Working Pressure","Burst Pressure","Material","Reinforcement","Connector","Standard","BRAND","MODEL"],
    ["52100","Equipment Type","Capacity / Size","Power / Engine","Working Width / Range","Material","Fuel / Drive","Application","Standard","BRAND","MODEL"],
    ["52200","Equipment Type","Capacity / Size","Power / Engine","Working Width / Range","Material","Fuel / Drive","Application","Standard","BRAND","MODEL"],
    ["52300","Equipment Type","Capacity / Size","Power / Engine","Working Width / Range","Material","Fuel / Drive","Application","Standard","BRAND","MODEL"],
    ["52400","Equipment Type","Capacity / Size","Power / Engine","Working Width / Range","Material","Fuel / Drive","Application","Standard","BRAND","MODEL"],
    ["52500","Equipment Type","Capacity / Size","Power / Engine","Working Width / Range","Material","Fuel / Drive","Application","Standard","BRAND","MODEL"],
    ["61100","Unsur hara utama","Kadar unsur hara","Bentuk fisik","Berat / kemasan","Kelarutan","Metode aplikasi","Grade","Standard / izin edar","BRAND","MODEL"],
    ["61200","Komposisi NPK","Unsur tambahan","Bentuk fisik","Berat / kemasan","Kelarutan","Metode aplikasi","Grade","Standard / izin edar","BRAND","MODEL"],
    ["61300","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["61400","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["61500","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["61600","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["61700","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["61800","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["62010","Jenis bahan bakar","Grade","Nilai kalor","Density","Sulfur content","Flash point","Satuan / kemasan","Standard","BRAND","MODEL"],
    ["62020","Jenis bahan bakar","Grade","Nilai kalor","Density","Sulfur content","Flash point","Satuan / kemasan","Standard","BRAND","MODEL"],
    ["62100","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["62200","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["62300","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["62400","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["62500","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["62600","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["62700","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["63111","Jenis aplikasi","Viscosity grade","Base oil","Performance class","Temperature range","Kemasan","Approval / compatibility","Standard","BRAND","MODEL"],
    ["63112","Jenis aplikasi","Viscosity grade","Base oil","Performance class","Temperature range","Kemasan","Approval / compatibility","Standard","BRAND","MODEL"],
    ["63113","Jenis aplikasi","Viscosity grade","Base oil","Performance class","Temperature range","Kemasan","Approval / compatibility","Standard","BRAND","MODEL"],
    ["63120","Jenis aplikasi","NLGI grade","Thickener type","Base oil","Temperature range","Load / EP rating","Kemasan","Standard","BRAND","MODEL"],
    ["63300","Chain Type","Pitch","Roller / Link Size","Width","Material / Grade","Strength","Application","Standard","BRAND","MODEL"],
    ["63400","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["64010","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["64020","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["64100","Nama bahan kimia","Kadar / konsentrasi","Grade","Bentuk fisik","Kemurnian","Kemasan","Fungsi proses","Standard / CAS / specification","BRAND","MODEL"],
    ["64200","Nama reagen","Konsentrasi","Grade reagent","Bentuk fisik","Kemurnian","Kemasan","Metode / penggunaan","CAS / standard","BRAND","MODEL"],
    ["64300","Jenis bahan kemasan","Kapasitas","Ukuran","Material","Gramasi / ketebalan","Warna","Printing / marking","Standard","BRAND","MODEL"],
    ["64310","Material","Ukuran","Kapasitas","Warna","Laminasi","Berat","Kemasan","Standard","BRAND","MODEL"],
    ["64320","Jenis bahan kemasan","Kapasitas","Ukuran","Material","Gramasi / ketebalan","Warna","Printing / marking","Standard","BRAND","MODEL"],
    ["64400","Nama bahan","Bahan aktif","Konsentrasi","Bentuk fisik","Dosis aplikasi","Kemasan","Fungsi proses","Standard","BRAND","MODEL"],
    ["64500","Jenis bahan","Bahan aktif","Konsentrasi","pH","Dosis aplikasi","Kemasan","Aplikasi","Standard","BRAND","MODEL"],
    ["64600","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["64710","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["64720","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["65100","Jenis cleaner","Bahan aktif","Konsentrasi","Bentuk fisik","Area aplikasi","pH","Kemasan","Standard / safety classification","BRAND","MODEL"],
    ["65200","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["65300","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["65400","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["65500","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["65600","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["65700","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["69100","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["71000","Capacity / TPH Steam","Working Pressure","Steam Temperature","Boiler Type","Fuel Type","Heating Surface","Material Tube","Grate / Furnace Type","BRAND","MODEL"],
    ["72110","Capacity","Basket Diameter","Basket Width","Feed Rate","Motor Power","RPM","Material Basket","Drive System","BRAND","MODEL"],
    ["72120","Capacity","Basket Diameter","Basket Height","Cycle Time","Motor Power","RPM","Material Basket","Volume Basket","BRAND","MODEL"],
    ["72210","Capacity","Basket Diameter","Basket Width","Feed Consistency","Motor Power","RPM","Material Basket","Drive System","BRAND","MODEL"],
    ["72300","Kapasitas","Tipe dryer/cooler","Panjang drum / chamber","Diameter drum","Air flow","Motor power","RPM","Material contact part","BRAND","MODEL"],
    ["72400","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["72500","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["73100","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["73200","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["73300","Filter Type","Size / Dimensions","Filter Rating / Mesh","Material","Capacity / Flow","Connection","Application","Standard","BRAND","MODEL"],
    ["73400","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["73500","Filter Type","Size / Dimensions","Filter Rating / Mesh","Material","Capacity / Flow","Connection","Application","Standard","BRAND","MODEL"],
    ["73600","Filter Type","Size / Dimensions","Filter Rating / Mesh","Material","Capacity / Flow","Connection","Application","Standard","BRAND","MODEL"],
    ["74110","Capacity (m³/jam)","Head (m)","Impeller Type","Shaft Seal","Material Casing","Material Impeller","Motor Power (kW)","RPM","BRAND","MODEL"],
    ["74120","Capacity","Head","Solid Size Max","Slurry Concentration","Material Casing","Material Impeller","Motor Power","RPM","BRAND","MODEL"],
    ["74130","Capacity","Head","Passage Size","Impeller Type","Material Casing","Material Impeller","Motor Power","RPM","BRAND","MODEL"],
    ["74140","Capacity","Head","Operating Pressure","Efficiency","Material Casing","Material Impeller","Motor Power","RPM","BRAND","MODEL"],
    ["74150","Capacity / Flow","Head / Pressure","Pump Type","Connection Size","Casing Material","Motor / Drive Power","RPM","Standard","BRAND","MODEL"],
    ["74160","Capacity / Flow","Head / Pressure","Pump Type","Connection Size","Casing Material","Motor / Drive Power","RPM","Standard","BRAND","MODEL"],
    ["74200","Capacity","Pressure","Rotor Type","Rotor Material","Casing Material","Motor Power","RPM","Connection Size","BRAND","MODEL"],
    ["74300","Capacity","Pressure","Screw Type","Number of Screw","Rotor Material","Motor Power","RPM","Viscosity Range","BRAND","MODEL"],
    ["74400","Capacity","Pressure","Gear Type","Gear Material","Casing Material","Motor Power","RPM","Connection Size","BRAND","MODEL"],
    ["74500","Capacity","Pressure","Rotor Type","Rotor Material","Casing Material","Motor Power","RPM","Connection Size","BRAND","MODEL"],
    ["74600","Capacity","Vacuum Level","Stage","Cooling Type","Casing Material","Motor Power","RPM","Connection Size","BRAND","MODEL"],
    ["74700","Capacity","Head","Impeller Type","Casing Material","Impeller Material","Motor Power","RPM","Connection Size","BRAND","MODEL"],
    ["74800","Flow Rate","Dosing Pressure","Accuracy","Head Material","Diaphragm Material","Motor Power","Stroke Rate","Connection Size","BRAND","MODEL"],
    ["74900","Flow Rate","Working Pressure","Displacement","Pump Type","Casing Material","Motor Power","RPM","Port Size","BRAND","MODEL"],
    ["74A00","Capacity","Pressure","Oil Viscosity Range","Pump Type","Casing Material","Motor Power","RPM","Connection Size","BRAND","MODEL"],
    ["74B00","Capacity","Head","Submergence Depth","Impeller Type","Casing Material","Motor Power","Voltage","Discharge Size","BRAND","MODEL"],
    ["74C00","Capacity","Working Pressure","Number of Stage","Pump Type","Casing Material","Motor Power","RPM","Connection Size","BRAND","MODEL"],
    ["75100","Capacity (FAD)","Working Pressure","Number of Stage","Number of Cylinder","Cooling System","Motor Power","RPM","Air Receiver Capacity","BRAND","MODEL"],
    ["75200","Capacity","Working Pressure","Screw Type","Cooling System","Motor Power","RPM","Air End Type","Air Dryer","BRAND","MODEL"],
    ["75300","Capacity","Discharge Pressure","Number of Stage","Impeller Type","Cooling System","Driver Type","Power","RPM","BRAND","MODEL"],
    ["75400","Capacity","Discharge Pressure","Number of Stage","Blade Type","Driver Type","Power","RPM","Control System","BRAND","MODEL"],
    ["76100","Ratio","Input Power (kW)","Output Torque (Nm)","Input RPM","Output RPM","Mounting Position","Shaft Arrangement","Service Factor","BRAND","MODEL"],
    ["76200","Ratio","Rated Torque","Input Power","Input RPM","Output RPM","Number of Stage","Mounting Position","Shaft Type","BRAND","MODEL"],
    ["76300","Ratio","Rated Torque","Input Power","Input RPM","Output RPM","Gear Angle","Mounting Position","Shaft Type","BRAND","MODEL"],
    ["76400","Ratio","Rated Torque","Input Power","Input RPM","Output RPM","Center Distance","Mounting Position","Shaft Type","BRAND","MODEL"],
    ["76500","Ratio","Rated Torque","Input Power","Input RPM","Output RPM","Number of Reduction Stage","Mounting Position","Shaft Type","BRAND","MODEL"],
    ["76600","Ratio","Rated Torque","Input Power","Input RPM","Output RPM","Gear Angle","Mounting Position","Shaft Arrangement","BRAND","MODEL"],
    ["77000","Power Output","Inlet Steam Pressure","Inlet Steam Temperature","Exhaust Pressure","Turbine Type","RPM","Coupling Type","Control System","BRAND","MODEL"],
    ["78000","Capacity / kVA","Voltage","Frequency","Phase","RPM","Power Factor","Insulation Class","Protection Class","BRAND","MODEL"],
    ["79000","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["7A000","Capacity / TCD","Roller Diameter","Roller Length","Number of Roller","Drive Type","Motor / Turbine Power","RPM","Hydraulic Pressure","BRAND","MODEL"],
    ["7B100","Motor Power","Ratio","Output RPM","Output Torque","Gear Type","Voltage","Mounting Position","Shaft Type","BRAND","MODEL"],
    ["7C100","Capacity / SWL","Span / Lift Height","Lifting Speed","Travel Speed","Motor Power","Voltage","Mounting / Rail","Standard","BRAND","MODEL"],
    ["7C200","Capacity / SWL","Span / Lift Height","Lifting Speed","Travel Speed","Motor Power","Voltage","Mounting / Rail","Standard","BRAND","MODEL"],
    ["7C300","Capacity / SWL","Span / Lift Height","Lifting Speed","Travel Speed","Motor Power","Voltage","Mounting / Rail","Standard","BRAND","MODEL"],
    ["7D100","Cooling Capacity","Water Flow","Inlet / Outlet Temperature","Fan Power","Fan Diameter","Construction Material","Cell / Dimension","Standard","BRAND","MODEL"],
    ["7D201","Air Flow / Capacity","Static Pressure","Fan Type","Fan Diameter","Motor Power","RPM","Material","Standard","BRAND","MODEL"],
    ["7D202","Air Flow / Capacity","Static Pressure","Fan Type","Fan Diameter","Motor Power","RPM","Material","Standard","BRAND","MODEL"],
    ["7D300","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["7D400","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["7D500","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["7E100","Capacity / kVA","Voltage","Frequency","Phase","RPM","Power Factor","Insulation Class","Protection Class","BRAND","MODEL"],
    ["7F100","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["7D600","Equipment Type","Capacity","Power","Speed / RPM","Pressure / Rating","Material","Connection / Mounting","Standard","BRAND","MODEL"],
    ["15347","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["38360","Display size","Display type / resolution","Touch interface","Communication ports / protocol","Memory / storage","Supply voltage","Environmental / IP rating","Standard","BRAND","MODEL"],
    ["19690","Tester type","Measurement parameter / index","Measurement range","Resolution","Sample capacity / size","Test method / cycle","Power supply","Standard","BRAND","MODEL"],
    ["15420","Gate type","Boom length","Opening / closing time","Motor power","Supply voltage","Control / communication","Duty cycle / IP rating","Standard","BRAND","MODEL"],
    ["48D00","Lamp / Fixture Type","Power","Voltage","Lamp Base / Fitting","Light Output","Color Temperature","IP Rating","Standard","BRAND","MODEL"],
    ["14310","Product Type","Size / Dimensions","Capacity / Rating","Material / Grade","Variant / Specification","Application","Performance Class","Standard","BRAND","MODEL"],
    ["134L0","Drill type","Power","Voltage","Chuck capacity","Noload speed","Impact / nonimpact","Power source","Standard","BRAND","MODEL"],
    ["35230","Gas service","Inlet pressure range","Outlet pressure range","Connection size / type","Flow capacity","Body material","Diaphragm / seal material","Standard","BRAND","MODEL"],
    ["33800","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["134M0","Ladder type","Height / length","Number of steps","Load capacity","Profile material","Fold / extension type","Width","Standard","BRAND","MODEL"],
    ["134N0","Jigsaw type","Power","Voltage","Stroke rate","Stroke length","Cutting capacity","Blade interface","Standard","BRAND","MODEL"],
    ["21800","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["21900","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["21A00","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["21B00","Lamp / Fixture Type","Power","Voltage","Lamp Base / Fitting","Light Output","Color Temperature","IP Rating","Standard","BRAND","MODEL"],
    ["63500","Material / Chemical Type","Grade / Composition","Concentration / Viscosity","Package Size","Physical Form","Application","Storage / Safety Class","Standard","BRAND","MODEL"],
    ["28450","Rated Current","Rated Voltage","Breaking Capacity","Number of Pole","Trip Characteristic","Mounting Type","IP Rating","Standard","BRAND","MODEL"],
    ["28460","Rated Current","Rated Voltage","Breaking Capacity","Number of Pole","Trip Characteristic","Mounting Type","IP Rating","Standard","BRAND","MODEL"],
    ["38460","Power factor range","Voltage range","Current range","Frequency range","Accuracy class","Display / indication","Connection / phase type","Standard","BRAND","MODEL"],
    ["38470","Voltage type","Voltage range","Resolution","Accuracy class","Display / scale","Input impedance","Mounting / connection","Standard","BRAND","MODEL"],
    ["382C0","Measurement type","Measurement range","Sensitivity","Frequency range","Output signal","Mounting","Housing / IP rating","Standard","BRAND","MODEL"],
    ["382D0","Sensor type","Temperature range","Probe size","Element / principle","Output / resistance","Sheath material","Connection","Standard","BRAND","MODEL"],
    ["382F0","Pressure range","Pressure type","Process connection","Output type","Supply voltage","Accuracy","Wetted material","Standard","BRAND","MODEL"],
    ["134O0","Micrometer type","Measuring range","Resolution","Accuracy","Frame size","Anvil / spindle type","Display / scale","Standard","BRAND","MODEL"],
    ["195F0","Filter paper type","Diameter / size","Pore size / grade","Basis weight","Material","Retention range","Flow rate","Standard","BRAND","MODEL"],
    ["197B0","Shape","Length","Diameter","Magnet material","Coating material","Temperature resistance","Chemical resistance","Standard","BRAND","MODEL"],
    ["11160","Jenis cat","Warna","Kemasan","Basis bahan","Daya sebar","Finishing","Area aplikasi","Standard / spesifikasi","BRAND","MODEL"],
    ["31110","Rail profile / type","Head width","Height","Base width","Weight per length","Material / grade","Length","Standard","BRAND","MODEL"],
    ["31120","Clamp type","Compatible rail profile","Bolt size","Clamping capacity","Material / grade","Surface treatment","Mounting configuration","Standard","BRAND","MODEL"],
    ["31130","Guide type","Compatible rope diameter","Groove dimensions","Overall dimensions","Material","Mounting type","Wear / surface treatment","Standard","BRAND","MODEL"],
    ["31210","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["31310","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["31610","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["31810","Capacity / Flow","Head / Pressure","Pump Type","Connection Size","Casing Material","Motor / Drive Power","RPM","Standard","BRAND","MODEL"],
    ["31820","Capacity / Flow","Head / Pressure","Pump Type","Connection Size","Casing Material","Motor / Drive Power","RPM","Standard","BRAND","MODEL"],
    ["31F00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["31G10","Seal Type","Size / Dimensions","Material","Hardness / Grade","Profile / Section","Pressure Rating","Temperature Range","Standard","BRAND","MODEL"],
    ["7D700","Air Flow / Capacity","Static Pressure","Fan Type","Fan Diameter","Motor Power","RPM","Material","Standard","BRAND","MODEL"],
    ["134P0","Cutter type","Blade size","Blade material","Cutting thickness","Handle material","Blade replaceable","Application","Standard","BRAND","MODEL"],
    ["48E00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48F00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["12C10","Cement type","Strength class","Composition / grade","Fineness","Setting time","Package weight","Application","Standard","BRAND","MODEL"],
    ["12C30","Aggregate type","Nominal size / grading","Material / source","Bulk density","Abrasion / strength class","Moisture / absorption","Application","Standard","BRAND","MODEL"],
    ["12D40","Lock type","Backset","Door thickness range","Latch / bolt type","Material / finish","Handing","Key / cylinder type","Standard","BRAND","MODEL"],
    ["134Q0","Gun type","Power","Voltage","Glue stick diameter","Temperature range","Heating time","Feed type","Standard","BRAND","MODEL"],
    ["48G00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["12D50","Key type","Key profile / blank","Length","Material","Finish / coating","Compatible lock / cylinder","Cut / uncut","Standard","BRAND","MODEL"],
    ["12AD0","Material / grade","Thickness","Width","Length","Surface / finish","Form","Tolerance","Standard","BRAND","MODEL"],
    ["195G0","pH range","Increment / resolution","Strip size","Indicator type","Pack quantity","Response time","Sample type","Standard","BRAND","MODEL"],
    ["36450","Clamp type","Pipe diameter range","Band / body width","Material","Fastener type","Load rating","Lining / coating","Standard","BRAND","MODEL"],
    ["12AE0","Polymer type / grade","Thickness","Width","Length","Color","Surface / finish","Temperature rating","Standard","BRAND","MODEL"],
    ["12C20","Sand type / source","Particle size range","Fineness modulus","Moisture content","Silt / clay content","Bulk density","Application","Standard","BRAND","MODEL"],
    ["33900","Fastener Type","Thread Size","Length / Thickness","Thread Pitch","Material / Grade","Head / Form","Coating / Finish","Standard","BRAND","MODEL"],
    ["23890","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["23880","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["134R0","Cutter type","Cutting length","Tile thickness capacity","Wheel diameter","Guide type","Base material","Manual / powered","Standard","BRAND","MODEL"],
    ["2C310","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["16340","Apron type","Material","Dimensions","Thickness","Heat / flame resistance","Fastening type","Protection class","Standard","BRAND","MODEL"],
    ["16350","Shield type","Lens / filter shade","Viewing area","Lens material","Headgear / mounting","Impact / heat protection","Protection rating","Standard","BRAND","MODEL"],
    ["3C300","Lamp / Fixture Type","Power","Voltage","Lamp Base / Fitting","Light Output","Color Temperature","IP Rating","Standard","BRAND","MODEL"],
    ["34A00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["195H0","Test method","Measurement range","Resolution","Reagent type","Number of tests","Sample volume","Result unit","Standard","BRAND","MODEL"],
    ["32600","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["134T0","Planer type","Power","Voltage","Planing width","Planing depth","Noload speed","Power source","Standard","BRAND","MODEL"],
    ["134S0","Kit type","Tool count","Primary contents","Drive / size range","Case type","Material","Application","Standard","BRAND","MODEL"],
    ["12AF0","Wire material / grade","Wire diameter","Barb spacing","Barb type","Roll length","Coating","Tensile class","Standard","BRAND","MODEL"],
    ["134U0","Brush type","Bristle material","Brush size","Shape","Handle / arbor","Bristle stiffness","Application","Standard","BRAND","MODEL"],
    ["134V0","Disc type","Diameter","Thickness","Bore","Abrasive material","Application material","Max RPM","Standard","BRAND","MODEL"],
    ["38480","Measuring range","Graduation / resolution","Accuracy","Dial diameter","Stem / lug type","Contact point type","Mounting shank size","Standard","BRAND","MODEL"],
    ["195I0","Capacity","Bottle material","Dropper material","Closure type","Drop size / outlet","Color","Chemical resistance","Standard","BRAND","MODEL"],
    ["18200","Air Flow / Capacity","Static Pressure","Fan Type","Fan Diameter","Motor Power","RPM","Material","Standard","BRAND","MODEL"],
    ["23900","Luas Penampang","Jumlah Inti","Tegangan Nominal","Material Konduktor","Material Isolasi","Temperature Rating","Panjang Roll","Standard","BRAND","MODEL"],
    ["134W0","Cutter type","Diameter","Flute count","Cutting length","Overall length","Shank diameter","Material / coating","Standard","BRAND","MODEL"],
    ["12AG0","Material / fiber","Thickness","Width","Length","Density / basis weight","Grade / hardness","Color","Standard","BRAND","MODEL"],
    ["48H00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["21C00","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["12AH0","Foam material","Thickness","Width","Length","Density","Hardness","Cell type","Standard","BRAND","MODEL"],
    ["28470","Rated Current","Rated Voltage","Breaking Capacity","Number of Pole","Trip Characteristic","Mounting Type","IP Rating","Standard","BRAND","MODEL"],
    ["12D70","Outlet type","Gutter size","Outlet diameter","Connection type","Material","Color / finish","Flow direction","Standard","BRAND","MODEL"],
    ["12D60","Hinge type","Length","Width","Thickness","Pin diameter","Material / finish","Load rating","Standard","BRAND","MODEL"],
    ["2E500","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["12D80","Mesh material","Mesh size","Wire diameter","Roll width","Roll length","Color / finish","Open area / weave type","Standard","BRAND","MODEL"],
    ["38490","Test voltage range","Insulation resistance range","Resolution","Accuracy","Test current / shortcircuit current","Display type","Safety category","Standard","BRAND","MODEL"],
    ["195J0","Spatula type","Length","Blade width","Blade material","Handle material","End shape","Sterile / nonsterile","Standard","BRAND","MODEL"],
    ["134X0","Tool bit type","Cross section / size","Length","Tool material","Cutting geometry","Hand / orientation","Application","Standard","BRAND","MODEL"],
    ["134Y0","Lens type","Magnification","Lens diameter","Lens material","Handle / stand type","Focal length","Illumination","Standard","BRAND","MODEL"],
    ["134Z0","Caliper type","Measuring capacity","Leg length","Material","Joint type","Scale / nonscale","Application","Standard","BRAND","MODEL"],
    ["362B0","Nominal size","Plug type","Thread type","Thread size / pitch","Material / grade","Pressure class","Head / drive type","Standard","BRAND","MODEL"],
    ["14320","Product Type","Size / Dimensions","Capacity / Rating","Material / Grade","Variant / Specification","Application","Performance Class","Standard","BRAND","MODEL"],
    ["12AI0","Wood species / grade","Thickness","Width","Length","Ply count","Surface grade","Bond / moisture class","Standard","BRAND","MODEL"],
    ["2D300","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["13610","Jenis router","Daya","Tegangan","Kecepatan tanpa beban (RPM)","Ukuran collet","Kedalaman potong / plunge","Sumber daya","Standard","BRAND","MODEL"],
    ["15160","Jenis barang","Ukuran","Warna","Material","Isi / kapasitas","Tipe","Satuan kemasan","Standard","BRAND","MODEL"],
    ["12D90","Gutter type","Profile / shape","Width / size","Length","Thickness","Material","Color / finish","Standard","BRAND","MODEL"],
    ["13620","Jenis jarum","Ukuran / nomor","Panjang","Diameter","Tipe ujung","Tipe mata jarum","Material","Standard","BRAND","MODEL"],
    ["13630","Jenis solder sucker","Mekanisme operasi","Kapasitas hisap","Ukuran nozzle","Material body","ESD safe","Kompatibilitas nozzle","Standard","BRAND","MODEL"],
    ["14400","Product Type","Size / Dimensions","Capacity / Rating","Material / Grade","Variant / Specification","Application","Performance Class","Standard","BRAND","MODEL"],
    ["15348","Jenis perangkat","Kapasitas / spesifikasi utama","Processor / speed","Memory","Storage","Interface","Power / voltage","Standard","BRAND","MODEL"],
    ["13640","Jenis tap","Thread standard","Diameter nominal","Pitch / TPI","Jumlah flute","Material","Tolerance / class","Standard","BRAND","MODEL"],
    ["21D00","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["195K0","Capacity","Bottle material","Nozzle type","Nozzle length","Closure type","Color","Chemical resistance","Standard","BRAND","MODEL"],
    ["18300","Product Type","Size / Dimensions","Capacity / Rating","Material / Grade","Variant / Specification","Application","Performance Class","Standard","BRAND","MODEL"],
    ["14500","Product Type","Size / Dimensions","Capacity / Rating","Material / Grade","Variant / Specification","Application","Performance Class","Standard","BRAND","MODEL"],
    ["36500","Valve Type","Nominal Size","Pressure Class","Connection Type","Body Material","Trim / Seat Material","Actuation","Standard","BRAND","MODEL"],
    ["3D900","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["31H00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["48M00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48I00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["31510","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["31520","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["2D400","Component Type","Electrical Rating","Voltage","Current / Power","Size / Capacity","Connection / Mounting","Protection Class","Standard","BRAND","MODEL"],
    ["11610","Jenis Material","Lebar","Tebal","Panjang Roll","Tegangan Maksimum","Temperatur Kerja","Warna","Standard","BRAND","MODEL"],
    ["64410","Nama bahan","Bahan aktif","Konsentrasi","Bentuk fisik","Dosis aplikasi","Kemasan","Fungsi proses","Standard","BRAND","MODEL"],
    ["64510","Jenis bahan","Bahan aktif","Konsentrasi","pH","Dosis aplikasi","Kemasan","Aplikasi","Standard","BRAND","MODEL"],
    ["12DA0","Caster type","Wheel diameter","Wheel width","Load capacity","Wheel material","Mounting type","Brake type","Standard","BRAND","MODEL"],
    ["48J00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["38370","Bus / network type","Compatible PLC / series","Connector type","Termination resistance","Number of ports","Mounting type","Environmental rating","Standard","BRAND","MODEL"],
    ["38380","Input voltage","Output voltage","Output current / power","Compatible PLC / series","Efficiency","Protection features","Mounting / form factor","Standard","BRAND","MODEL"],
    ["26600","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["14600","Product Type","Size / Dimensions","Capacity / Rating","Material / Grade","Variant / Specification","Application","Performance Class","Standard","BRAND","MODEL"],
    ["38281","Cartridge / pen type","Ink color","Tip / trace width","Compatible recorder","Cartridge size","Ink type","Pack quantity","Standard","BRAND","MODEL"],
    ["12DB0","Bolt type","Length","Width","Bolt diameter","Throw / travel","Material / finish","Mounting type","Standard","BRAND","MODEL"],
    ["13650","Panjang blade","Lebar blade","Material blade","Material stock / handle","Graduation","Accuracy / squareness","Unit ukur","Standard","BRAND","MODEL"],
    ["28540","Power","Voltage","Phase","RPM / Pole","Frame Size","Mounting","Protection Class","Insulation Class","BRAND","MODEL"],
    ["26700","Jenis","Arus Nominal","Tegangan Nominal","Jumlah Pole","Jumlah Gang","IP Rating","Material","Standard","BRAND","MODEL"],
    ["12DC0","Product type","Dimensions","Thickness","Material / grade","Profile","Coating / finish","Application","Standard","BRAND","MODEL"],
    ["12DD0","Product type","Dimensions","Thickness","Material / grade","Profile","Coating / finish","Application","Standard","BRAND","MODEL"],
    ["51550","Component type","Dimensions","Material / grade","Thickness / section","Equipment / application","Design pressure","Design temperature","Standard","BRAND","MODEL"],
    ["64330","Band type","Width","Thickness","Material","Tensile strength","Length / roll","Surface / coating","Standard","BRAND","MODEL"],
    ["65800","Product type","Form","Package size","Base / chemistry","Finish","Application method","Safety / composition","Standard","BRAND","MODEL"],
    ["12C40","Paving type","Dimensions","Thickness","Material / mix","Strength class","Surface finish","Color","Standard","BRAND","MODEL"],
    ["12B15","Insulation type","Diameter","Material / fiber","Density","Temperature rating","Length","Application","Standard","BRAND","MODEL"],
    ["15430","Reader type","Frequency","Reading range","Interface / protocol","Power supply","IP rating","Mounting","Standard","BRAND","MODEL"],
    ["15440","Card type","Frequency","Memory / chip","Protocol","Dimensions","Material","Security feature","Standard","BRAND","MODEL"],
    ["197C0","Hood type","Working dimensions","Airflow capacity","Blower power","Construction material","Duct size","Utility / control","Standard","BRAND","MODEL"],
    ["2F100","Enclosure type","Dimensions","Material","IP rating","Mounting","Door / lock type","Finish / coating","Standard","BRAND","MODEL"],
    ["238A0","Gland type","Cable diameter range","Thread / entry size","Material","IP rating","Sealing material","Hazardousarea rating","Standard","BRAND","MODEL"],
    ["28140","Motor type","Power","Voltage","Phase","Speed / RPM","Frame size","Mounting","Standard","BRAND","MODEL"],
    ["28150","Motor type","Power","Voltage","Phase","Speed / RPM","Frame size","Mounting","Standard","BRAND","MODEL"],
    ["28310","Instrument type","Measured / controlled parameter","Range / rating","Accuracy / class","Output / signal","Power supply","Connection / mounting","Standard","BRAND","MODEL"],
    ["2A500","Equipment type","Input rating","Output rating","Capacity / power","Phase","Protection feature","Mounting / form factor","Standard","BRAND","MODEL"],
    ["2B200","Equipment type","Input rating","Output rating","Capacity / power","Phase","Protection feature","Mounting / form factor","Standard","BRAND","MODEL"],
    ["31530","Component type","Dimensions","Material / grade","Thickness / section","Equipment / application","Design pressure","Design temperature","Standard","BRAND","MODEL"],
    ["31540","Component type","Dimensions","Material / grade","Thickness / section","Equipment / application","Design pressure","Design temperature","Standard","BRAND","MODEL"],
    ["31550","Component type","Dimensions","Material / grade","Thickness / section","Equipment / application","Design pressure","Design temperature","Standard","BRAND","MODEL"],
    ["31560","Component type","Dimensions","Material / grade","Thickness / section","Equipment / application","Design pressure","Design temperature","Standard","BRAND","MODEL"],
    ["31I00","Component type","Dimensions","Material","Hardness / grade","Profile / section","Application / equipment","Temperature / pressure rating","Standard","BRAND","MODEL"],
    ["31J00","Component type","Dimensions","Material / grade","Thickness / section","Equipment / application","Design pressure","Design temperature","Standard","BRAND","MODEL"],
    ["31K00","Component type","Dimensions","Material / grade","Thickness / section","Equipment / application","Design pressure","Design temperature","Standard","BRAND","MODEL"],
    ["32900","Component type","Dimensions","Material","Hardness / grade","Profile / section","Application / equipment","Temperature / pressure rating","Standard","BRAND","MODEL"],
    ["32A10","Component type","Dimensions","Material","Hardness / grade","Profile / section","Application / equipment","Temperature / pressure rating","Standard","BRAND","MODEL"],
    ["32A20","Component type","Dimensions","Material","Hardness / grade","Profile / section","Application / equipment","Temperature / pressure rating","Standard","BRAND","MODEL"],
    ["33A00","Bolt type","Thread size","Length","Thread pitch","Material / grade","Head type","Coating / finish","Standard","BRAND","MODEL"],
    ["37430","Screen type","Dimensions","Opening / mesh","Material","Thickness / wire size","Equipment / application","Capacity / rating","Standard","BRAND","MODEL"],
    ["38390","Instrument type","Measured / controlled parameter","Range / rating","Accuracy / class","Output / signal","Power supply","Connection / mounting","Standard","BRAND","MODEL"],
    ["384A0","Instrument type","Measured / controlled parameter","Range / rating","Accuracy / class","Output / signal","Power supply","Connection / mounting","Standard","BRAND","MODEL"],
    ["382G0","Instrument type","Measured / controlled parameter","Range / rating","Accuracy / class","Output / signal","Power supply","Connection / mounting","Standard","BRAND","MODEL"],
    ["382H0","Instrument type","Measured / controlled parameter","Range / rating","Accuracy / class","Output / signal","Power supply","Connection / mounting","Standard","BRAND","MODEL"],
    ["382I0","Instrument type","Measured / controlled parameter","Range / rating","Accuracy / class","Output / signal","Power supply","Connection / mounting","Standard","BRAND","MODEL"],
    ["382J0","Instrument type","Measured / controlled parameter","Range / rating","Accuracy / class","Output / signal","Power supply","Connection / mounting","Standard","BRAND","MODEL"],
    ["382K0","Type / function","Size / dimensions","Capacity / rating","Material / grade","Connection / mounting","Application / equipment","Performance class","Standard","BRAND","MODEL"],
    ["3B600","Solder alloy","Wire diameter","Flux type / content","Melting range","Spool weight","Application","RoHS / composition","Standard","BRAND","MODEL"],
    ["3DA00","Pump type","Capacity / flow","Head / pressure","Power / drive","Connection size","Material","Speed / RPM","Standard","BRAND","MODEL"],
    ["48K00","Component type","Dimensions","Material","Hardness / grade","Profile / section","Application / equipment","Temperature / pressure rating","Standard","BRAND","MODEL"],
    ["48L00","Component type","Dimensions / size","Material","Load / rating","Fit / connection","Application / vehicle","Lubrication / seal","Standard","BRAND","MODEL"],
    ["64520","Resin type","Ionic form","Particle size","Exchange capacity","Moisture content","Operating pH / temperature","Package size","Standard","BRAND","MODEL"],
    ["74D00","Pump type","Capacity / flow","Head / pressure","Power / drive","Connection size","Material","Speed / RPM","Standard","BRAND","MODEL"],
    ["74E00","Pump type","Capacity / flow","Head / pressure","Power / drive","Connection size","Material","Speed / RPM","Standard","BRAND","MODEL"],
    ["7D800","Instrument type","Measured / controlled parameter","Range / rating","Accuracy / class","Output / signal","Power supply","Connection / mounting","Standard","BRAND","MODEL"],
    ["12100","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["12200","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["12400","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["12900","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["12E00","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["12F00","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["12G00","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["12H00","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["12I00","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["13100","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13200","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13700","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13800","PPE type","Size","Material","Protection rating","Color","Application","Certification","Standard","BRAND","MODEL"],
    ["13900","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13A00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13B00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13C00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13D00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13E00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13F00","PPE type","Size","Material","Protection rating","Color","Application","Certification","Standard","BRAND","MODEL"],
    ["13G00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13H00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13I00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["13J00","Tool / product type","Size / dimensions","Capacity / range","Material","Handle / connection","Application","Performance / rating","Standard","BRAND","MODEL"],
    ["15500","Channel count","Recording resolution","Storage capacity","Video input / output","Network interface","Compression format","Supply voltage","Standard","BRAND","MODEL"],
    ["17000","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["19100","Labware / equipment type","Capacity / range","Size / dimensions","Material","Connection / closure","Accuracy / performance","Application","Standard","BRAND","MODEL"],
    ["19200","Labware / equipment type","Capacity / range","Size / dimensions","Material","Connection / closure","Accuracy / performance","Application","Standard","BRAND","MODEL"],
    ["19800","Labware / equipment type","Capacity / range","Size / dimensions","Material","Connection / closure","Accuracy / performance","Application","Standard","BRAND","MODEL"],
    ["19900","Labware / equipment type","Capacity / range","Size / dimensions","Material","Connection / closure","Accuracy / performance","Application","Standard","BRAND","MODEL"],
    ["19A00","Labware / equipment type","Capacity / range","Size / dimensions","Material","Connection / closure","Accuracy / performance","Application","Standard","BRAND","MODEL"],
    ["19B00","Labware / equipment type","Capacity / range","Size / dimensions","Material","Connection / closure","Accuracy / performance","Application","Standard","BRAND","MODEL"],
    ["19C00","Labware / equipment type","Capacity / range","Size / dimensions","Material","Connection / closure","Accuracy / performance","Application","Standard","BRAND","MODEL"],
    ["1A000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1C000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1D000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1E000","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["1F000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1G000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1H000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1I000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1J000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1K000","Component / valve type","Nominal size","Connection type","Pressure class / rating","Material / grade","Temperature rating","Actuation / flow characteristic","Standard","BRAND","MODEL"],
    ["1L000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1M000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1N000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1O000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1P000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1Q000","Material / product type","Size / dimensions","Thickness / diameter","Material / grade","Density / weight","Finish / form","Application","Standard","BRAND","MODEL"],
    ["1R000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["1S000","Product type","Size / capacity","Material","Rating / specification","Connection / mounting","Finish / color","Application","Standard","BRAND","MODEL"],
    ["24000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["27000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["29000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2G000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2H000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2I000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2J000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2K000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2L000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2M000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2N000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2O000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2P000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2Q000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2R000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2S000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2T000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2U000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2V000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2W000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2X000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2Y000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["2Z000","Component type","Voltage rating","Current / power rating","Size / capacity","Connection / mounting","Material / insulation class","Protection / performance rating","Standard","BRAND","MODEL"],
    ["31400","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31700","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31900","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31A00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31B00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31C00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["31D00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31L00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["31M00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31N00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31O00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31P00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31Q00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31R00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31S00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["31T00","Component Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fit","Equipment / Application","Performance Class","Standard","BRAND","MODEL"],
    ["31U00","Component type","Size / dimensions","Material / grade","Capacity / rating","Connection / fit","Equipment / application","Surface / hardness","Standard","BRAND","MODEL"],
    ["32B00","Seal / component type","Size / dimensions","Material","Hardness / grade","Profile / section","Pressure rating","Temperature range","Application / equipment","BRAND","MODEL"],
    ["32C00","Seal / component type","Size / dimensions","Material","Hardness / grade","Profile / section","Pressure rating","Temperature range","Application / equipment","BRAND","MODEL"],
    ["32D00","Seal / component type","Size / dimensions","Material","Hardness / grade","Profile / section","Pressure rating","Temperature range","Application / equipment","BRAND","MODEL"],
    ["32E00","Seal / component type","Size / dimensions","Material","Hardness / grade","Profile / section","Pressure rating","Temperature range","Application / equipment","BRAND","MODEL"],
    ["32F00","Seal / component type","Size / dimensions","Material","Hardness / grade","Profile / section","Pressure rating","Temperature range","Application / equipment","BRAND","MODEL"],
    ["36600","Component / valve type","Nominal size","Connection type","Pressure class / rating","Material / grade","Temperature rating","Actuation / flow characteristic","Standard","BRAND","MODEL"],
    ["36700","Component / valve type","Nominal size","Connection type","Pressure class / rating","Material / grade","Temperature rating","Actuation / flow characteristic","Standard","BRAND","MODEL"],
    ["36800","Component / valve type","Nominal size","Connection type","Pressure class / rating","Material / grade","Temperature rating","Actuation / flow characteristic","Standard","BRAND","MODEL"],
    ["36900","Component / valve type","Nominal size","Connection type","Pressure class / rating","Material / grade","Temperature rating","Actuation / flow characteristic","Standard","BRAND","MODEL"],
    ["36A00","Component / valve type","Nominal size","Connection type","Pressure class / rating","Material / grade","Temperature rating","Actuation / flow characteristic","Standard","BRAND","MODEL"],
    ["36B00","Component / valve type","Nominal size","Connection type","Pressure class / rating","Material / grade","Temperature rating","Actuation / flow characteristic","Standard","BRAND","MODEL"],
    ["38100","Weight value","Accuracy class","Material","Shape / type","Tolerance","Calibration certificate","Set / single","Standard","BRAND","MODEL"],
    ["38500","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38600","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38700","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38800","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38900","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38A00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38B00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38C00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38D00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38E00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38F00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38G00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38H00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38I00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38J00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38K00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38L00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38M00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38N00","Consumable type","Recorder compatibility","Size / dimensions","Color","Material","Capacity / quantity","Application","Standard","BRAND","MODEL"],
    ["38O00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38P00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38Q00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38R00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38S00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38T00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38U00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38V00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["38W00","Instrument / sensing type","Measuring / operating range","Process / electrical connection","Output / signal","Supply voltage","Accuracy / resolution","Enclosure / material / IP","Standard","BRAND","MODEL"],
    ["48N00","Component type","Vehicle / equipment compatibility","Size / dimensions","Material","Position / application","Connection / fit","Performance / rating","Standard","BRAND","MODEL"],
    ["48O00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48P00","Component type","Vehicle / equipment compatibility","Size / dimensions","Material","Position / application","Connection / fit","Performance / rating","Standard","BRAND","MODEL"],
    ["48Q00","Component type","Vehicle / equipment compatibility","Size / dimensions","Material","Position / application","Connection / fit","Performance / rating","Standard","BRAND","MODEL"],
    ["48R00","Component type","Vehicle / equipment compatibility","Size / dimensions","Material","Position / application","Connection / fit","Performance / rating","Standard","BRAND","MODEL"],
    ["48S00","Component type","Vehicle / equipment compatibility","Size / dimensions","Material","Position / application","Connection / fit","Performance / rating","Standard","BRAND","MODEL"],
    ["48T00","Component type","Vehicle / equipment compatibility","Size / dimensions","Material","Position / application","Connection / fit","Performance / rating","Standard","BRAND","MODEL"],
    ["48U00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48V00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48W00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48X00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["48Y00","Component type","Vehicle / equipment compatibility","Size / dimensions","Material","Position / application","Connection / fit","Performance / rating","Standard","BRAND","MODEL"],
    ["48Z00","Component / Vehicle Type","Size / Capacity","Material","Rating / Specification","Position / Application","Compatibility","Performance Class","Standard","BRAND","MODEL"],
    ["53000","Tray type","Cell count","Cell size","Overall dimensions","Material","Thickness / weight","Application / crop","Standard","BRAND","MODEL"],
    ["64A00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64B00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64C00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64D00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64E00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64F00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64G00","Consumable type","Ink / solvent base","Color","Pack volume","Printer compatibility","Drying / performance class","Application","Standard / specification","BRAND","MODEL"],
    ["64H00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64I00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64J00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64K00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64L00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64M00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64N00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64O00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["64P00","Chemical / product type","Composition / active ingredient","Concentration / purity","Physical form","Grade","Package size","Application / function","Standard / specification","BRAND","MODEL"],
    ["7B200","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7G000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7H000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7I000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7J000","Component type","Size / dimensions","Material / grade","Equipment compatibility","Connection / fit","Position / application","Performance class","Standard","BRAND","MODEL"],
    ["7K000","Pump / kit type","Capacity / flow","Pressure rating","Connection size / type","Material","Drive / operation","Equipment compatibility","Standard","BRAND","MODEL"],
    ["7L000","Pump / kit type","Capacity / flow","Pressure rating","Connection size / type","Material","Drive / operation","Equipment compatibility","Standard","BRAND","MODEL"],
    ["7M000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7N000","Blade type","Dimensions","Material / grade","Hardness","Edge profile","Mounting / hole pattern","Equipment compatibility","Standard","BRAND","MODEL"],
    ["7O000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7P000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7Q000","Pump / kit type","Capacity / flow","Pressure rating","Connection size / type","Material","Drive / operation","Equipment compatibility","Standard","BRAND","MODEL"],
    ["7R000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7S000","Component type","Size / dimensions","Material / grade","Equipment compatibility","Connection / fit","Position / application","Performance class","Standard","BRAND","MODEL"],
    ["7T000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7U000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["7V000","Equipment type","Capacity","Power","Speed / RPM","Operating pressure / rating","Material","Connection / mounting","Standard","BRAND","MODEL"],
    ["74170","Capacity / Flow","Head / Pressure","Impeller Type","Shaft Seal","Casing Material","Impeller Material","Motor / Drive Power","RPM","BRAND","MODEL"],
    ["2A213","Kapasitas / Power","Input Voltage","Output Voltage","Output Current","Frequency","Phase","Control Method / IO","IP Rating","BRAND","MODEL"],
    ["76700","Ratio","Input Power","Rated Torque","Input RPM","Output RPM","Number of Stage","Mounting Position","Shaft Arrangement / Type","BRAND","MODEL"],
    ["11135","Jenis Cat","Warna","Kemasan","Basis Bahan","Daya Sebar","Finishing","Area Aplikasi","Standard / Spesifikasi","BRAND","MODEL"],
    ["21140","Daya (Watt)","Tegangan","Tipe Dudukan (Base)","Bentuk Bohlam","Warna Cahaya","Umur Pakai","Material Bohlam","Standard","BRAND","MODEL"],
    ["3A250","Bearing Designation / Series","Bore Diameter","Outer Diameter","Width","Load Direction / Rating","Clearance / Precision Class","Cage / Material","Standard","BRAND","MODEL"],
    ["32510","Seal Profile / Type","Primary Diameter","Secondary Diameter","Width / Height","Material","Hardness","Pressure Rating","Temperature Range","BRAND","MODEL"],
    ["11170","Jenis Cat / Coating","Warna","Kemasan","Basis Bahan","Daya Sebar","Finishing","Area Aplikasi / Substrate","Standard / Spesifikasi","BRAND","MODEL"],
    ["3A900","Bearing Designation / Series","Bore Diameter","Outer Diameter","Width","Load / Rating","Clearance / Precision Class","Seal / Shield","Standard","BRAND","MODEL"],
    ["21E00","Daya (Watt)","Tegangan","Tipe Dudukan / Base","Warna Cahaya","Luminous Flux","Beam Angle","IP Rating","Standard","BRAND","MODEL"],
    ["23823","Conductor / Cable Size","Number of Core / Contact","Rated Voltage","Rated Current","Conductor / Contact Material","Insulation / Body Material","Connection / Terminal Type","Standard","BRAND","MODEL"],
    ["31V00","Clamp Type","Size / Dimensions","Material / Grade","Capacity / Rating","Connection / Fastening","Equipment / Application","Surface / Finish","Standard","BRAND","MODEL"],
    ["21F00","Daya (Watt)","Tegangan","Lamp / Fixture Size","Luminous Flux","Color Temperature / Color","Beam Angle","Mounting Type / IP Rating","Standard","BRAND","MODEL"],
    ["74F00","Capacity / Flow","Head / Pressure","Pump Type / Height","Connection Size","Casing Material","Impeller Material","Motor / Drive Power","RPM","BRAND","MODEL"],
    ["32400","Seal Type / Profile","Primary Diameter","Secondary Diameter","Width / Height","Material","Hardness / Grade","Pressure / Temperature Rating","Application / Standard","BRAND","MODEL"],
    ["28480","Rated Current","Rated Voltage","Breaking / Insulation Rating","Number of Pole","Frequency / Trip Characteristic","Mounting / Connection","Protection / Performance Rating","Standard","BRAND","MODEL"],
    ["2E600","Component / Coil Type","Voltage","Current / Power","Frequency","Coil / Size Designation","Connection / Mounting","Insulation / Protection Class","Standard","BRAND","MODEL"],
    ["22400","Lamp Holder / Base Type","Rated Voltage","Rated Current / Power","Body Material","Mounting / Cap Type","Terminal / Contact Type","Color / Finish","Standard","BRAND","MODEL"],
    ["36C00","Valve Type / Function","Nominal Size","Pressure Class / Rating","Connection Type","Body Material","Trim / Seat Material","Actuation / Operator","Equipment / Application","BRAND","MODEL"],
    ["75500","Capacity","Working / Discharge Pressure","Compressor Type","Number of Stage","Cooling System","Driver / Motor Power","RPM","Air Receiver / Connection Size","BRAND","MODEL"],
    ["31W00","Joint / Linkage Type","Size / Dimensions","Material / Grade","Connection / End Type","Flexibility / Movement","Load / Rating","Equipment / Application","Standard","BRAND","MODEL"],
    ["69200","Jenis Reagen","Komposisi Kimia","Konsentrasi","Bentuk Fisik","Grade Kemurnian","Isi/Kemasan","Metode Analisis","Standar Reagen","BRAND","MODEL"],
    ["49400","Kapasitas Angkut","Daya Mesin","Jenis Mesin","Jenis Penggerak","Lebar Track","Dimensi Unit","Berat Operasi","Tipe Bak Angkut","BRAND","MODEL"],
    ["13110","Kapasitas Volume","Material Plastik","Bentuk","Dimensi","Warna","Ketebalan","Jenis Pegangan","Penggunaan","BRAND","MODEL"],
];

// Function
// function prosesAturanDigit($aturan_digit)
// {
//     $counts = [];
//     $duplicates = [];

//     foreach ($aturan_digit as $index => $row) {
//         $kode = $row[0] ?? null;
//         if ($kode !== null) {
//             if (!isset($counts[$kode])) {
//                 $counts[$kode] = [];
//             }
//             $counts[$kode][] = $index;
//         }
//     }

//     foreach ($counts as $kode => $indexes) {
//         if (count($indexes) > 1) {
//             $duplicates[$kode] = $indexes;
//         }
//     }

//     if (!empty($duplicates)) {
//         echo "<h3>Ditemukan Kode Duplikat!</h3>";
//         echo "<ul>";
//         foreach ($duplicates as $kode => $indexes) {
//             $baris = array_map(function ($i) {
//                 return $i + 1;
//             }, $indexes); // Baris ke-1, 2, dst.
//             echo "<li>Kode <b>'$kode'</b> muncul sebanyak <b>" . count($indexes) . "x</b> pada baris ke: " . implode(', ', $baris) . "</li>";
//         }
//         echo "</ul>";
//     } else {
//         echo "<pre>";
//         echo "Tidak ada kode duplikat dalam array.";
//         echo "</pre>";
//     }
// }

function prosesAturanDigit($aturan_digit, $conn = null)
{
    // Mapping kode kelompok_utama berdasarkan nomor urut/id (1 => '30', 2 => '31', dst.)
    // serta fallback berdasarkan digit/karakter pertama kode yang ada di kelompok_utama
    $map_by_id   = [];
    $map_by_kode = [];

    if ($conn) {
        $res = mysqli_query($conn, "SELECT id, kode FROM kelompok_utama ORDER BY id ASC");
        if ($res) {
            $urutan = 1;
            while ($row = mysqli_fetch_assoc($res)) {
                $kode_bersih = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode']));
                if ($kode_bersih === '') {
                    continue;
                }
                $id_utama = (int) $row['id'];
                $map_by_id[$id_utama] = $kode_bersih;
                if (!isset($map_by_id[$urutan])) {
                    $map_by_id[$urutan] = $kode_bersih;
                }

                $awalan = substr($kode_bersih, 0, 1);
                if (!isset($map_by_kode[$awalan])) {
                    $map_by_kode[$awalan] = $kode_bersih;
                }
                $urutan++;
            }
        }
    }

    // Ubah hanya karakter/digit pertama pada $row[0]
    foreach ($aturan_digit as &$row) {
        if (!isset($row[0]) || trim((string) $row[0]) === '') {
            continue;
        }

        $kode_asal = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row[0]));
        $char_awal = substr($kode_asal, 0, 1);
        $num_awal  = (int) $char_awal;

        if ($num_awal > 0 && isset($map_by_id[$num_awal])) {
            $row[0] = substr_replace($kode_asal, $map_by_id[$num_awal], 0, 1);
        } elseif (isset($map_by_kode[$char_awal])) {
            $row[0] = substr_replace($kode_asal, $map_by_kode[$char_awal], 0, 1);
        }
    }
    unset($row);

    // Cek kode duplikat setelah digit awal diperbarui
    $counts     = [];
    $duplicates = [];

    foreach ($aturan_digit as $index => $row) {
        $kode = $row[0] ?? null;
        if ($kode !== null && $kode !== '') {
            $counts[$kode][] = $index;
        }
    }

    foreach ($counts as $kode => $indexes) {
        if (count($indexes) > 1) {
            $duplicates[$kode] = $indexes;
        }
    }

    if (!empty($duplicates)) {
        echo "<h3>Ditemukan Kode Duplikat!</h3><ul>";
        foreach ($duplicates as $kode => $indexes) {
            $baris = array_map(fn($i) => $i + 1, $indexes);
            echo "<li>Kode <b>'$kode'</b> muncul sebanyak <b>" . count($indexes) . "x</b> pada baris ke: " . implode(', ', $baris) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<pre>Tidak ada kode duplikat dalam array.</pre>";
    }

    return $aturan_digit;
}

function resetAturanDigit($conn, $data)
{
    try {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");

        $truncateQuery = "TRUNCATE TABLE aturan_digit";
        if (!mysqli_query($conn, $truncateQuery)) {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
            throw new Exception("Gagal melakukan TRUNCATE: " . mysqli_error($conn));
        }

        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

        $values = [];
        foreach ($data as $row) {
            $kode_raw = trim((string) ($row[0] ?? ''));
            if ($kode_raw === '') {
                continue;
            }

            $kode = mysqli_real_escape_string($conn, $kode_raw);

            $param_d6  = isset($row[1])  && $row[1]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[1])  . "'" : "NULL";
            $param_d7  = isset($row[2])  && $row[2]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[2])  . "'" : "NULL";
            $param_d8  = isset($row[3])  && $row[3]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[3])  . "'" : "NULL";
            $param_d9  = isset($row[4])  && $row[4]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[4])  . "'" : "NULL";
            $param_d10 = isset($row[5])  && $row[5]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[5])  . "'" : "NULL";
            $param_d11 = isset($row[6])  && $row[6]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[6])  . "'" : "NULL";
            $param_d12 = isset($row[7])  && $row[7]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[7])  . "'" : "NULL";
            $param_d13 = isset($row[8])  && $row[8]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[8])  . "'" : "NULL";
            $param_d14 = isset($row[9])  && $row[9]  !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[9])  . "'" : "NULL";
            $param_d15 = isset($row[10]) && $row[10] !== '' ? "'" . mysqli_real_escape_string($conn, (string) $row[10]) . "'" : "NULL";

            $values[] = "('$kode', $param_d6, $param_d7, $param_d8, $param_d9, $param_d10, $param_d11, $param_d12, $param_d13, $param_d14, $param_d15)";
        }

        if (!empty($values)) {
            $insertQuery = "INSERT INTO aturan_digit (
                kode_kategori, 
                param_d6, param_d7, param_d8, param_d9, param_d10, 
                param_d11, param_d12, param_d13, param_d14, param_d15
            ) VALUES " . implode(', ', $values);

            if (mysqli_query($conn, $insertQuery)) {
                echo "<b>Berhasil!</b> Tabel <code>aturan_digit</code> telah dikosongkan dan diisi ulang dengan " . count($values) . " data baru.";
                return true;
            }

            throw new Exception("Gagal insert data: " . mysqli_error($conn));
        }

        return false;
    } catch (Exception $e) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        echo "<b>Error:</b> " . $e->getMessage();
        return false;
    }
}

function resetKelompokUtama($conn, $data)
{
    try {
        // 1. Matikan Foreign Key Check & Lakukan TRUNCATE
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");

        $truncateQuery = "TRUNCATE TABLE kelompok_utama";
        if (!mysqli_query($conn, $truncateQuery)) {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
            throw new Exception("Gagal melakukan TRUNCATE: " . mysqli_error($conn));
        }

        // Aktifkan kembali Foreign Key Check
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

        // 2. Susun Single Multi-Insert Query
        $values = [];
        foreach ($data as $row) {
            $kode        = mysqli_real_escape_string($conn, trim((string) ($row[0] ?? '')));
            $keterangan  = mysqli_real_escape_string($conn, trim((string) ($row[1] ?? '')));
            $nama_barang = mysqli_real_escape_string($conn, trim((string) ($row[2] ?? '')));

            if ($kode === '' && $keterangan === '' && $nama_barang === '') {
                continue;
            }

            $values[] = "('$kode', '$keterangan', '$nama_barang')";
        }

        if (!empty($values)) {
            $insertQuery = "INSERT INTO kelompok_utama (kode, keterangan, nama_barang) VALUES " . implode(', ', $values);

            if (mysqli_query($conn, $insertQuery)) {
                echo "<b>Berhasil!</b> Tabel <code>kelompok_utama</code> telah dikosongkan dan diisi ulang dengan " . count($values) . " data baru.";
                return true;
            }

            throw new Exception("Gagal insert data: " . mysqli_error($conn));
        }

        return false;
    } catch (Exception $e) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        echo "<b>Error:</b> " . $e->getMessage();
        return false;
    }
}

function resetSubKelompokUtama($conn, $data)
{
    try {
        // 1. Mapping id kelompok_utama => [id, kode]
        $map_d1 = [];
        $res = mysqli_query($conn, "SELECT id, kode FROM kelompok_utama");
        if (!$res) {
            throw new Exception("Gagal membaca kelompok_utama: " . mysqli_error($conn));
        }
        while ($row = mysqli_fetch_assoc($res)) {
            $id_utama = (int) $row['id'];
            $map_d1[$id_utama] = [
                'id'   => $id_utama,
                'kode' => trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode'])),
            ];
        }

        if (empty($map_d1)) {
            throw new Exception("Tabel kelompok_utama kosong, isi dulu sebelum mengisi sub_kelompok_utama.");
        }

        // 2. Matikan FK Check & Truncate
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
        if (!mysqli_query($conn, "TRUNCATE TABLE sub_kelompok_utama")) {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
            throw new Exception("Gagal melakukan TRUNCATE: " . mysqli_error($conn));
        }
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

        // 3. Susun Multi-Insert
        $values = [];
        foreach ($data as $i => $item) {
            $raw_id = (string) ($item[0] ?? '');
            $id_str = preg_replace('/\D/', '', $raw_id); // ambil digit ID kelompok_utama

            if ($id_str === '') {
                // baris kosong/header: lewati
                continue;
            }

            $kelompok_utama_id = (int) $id_str;
            if (!isset($map_d1[$kelompok_utama_id])) {
                throw new Exception(
                    "Baris " . ($i + 1) . ": id kelompok_utama '$raw_id' tidak ditemukan. " .
                    "ID di database: " . implode(', ', array_keys($map_d1))
                );
            }

            // D2: kode asli dari $item[1] (buang spasi biasa maupun non-breaking)
            $d2          = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[1] ?? '')));
            $ket         = mysqli_real_escape_string($conn, trim((string) ($item[2] ?? '')));
            $nama_barang = mysqli_real_escape_string($conn, trim((string) ($item[3] ?? '')));

            $kode_utama = $map_d1[$kelompok_utama_id]['kode']; // KODE dari kelompok_utama (misal: 30)
            $gabungan   = $kode_utama . $d2;                   // Gabungan kode kelompok_utama + D2

            $kode_esc     = mysqli_real_escape_string($conn, $d2);
            $gabungan_esc = mysqli_real_escape_string($conn, $gabungan);

            $values[] = "($kelompok_utama_id, '$kode_esc', '$gabungan_esc', '$ket', '$nama_barang')";
        }

        if (!empty($values)) {
            $sql = "INSERT INTO sub_kelompok_utama (kelompok_utama_id, kode, gabungan, keterangan, nama_barang) VALUES " . implode(', ', $values);

            if (mysqli_query($conn, $sql)) {
                echo "<b>Berhasil!</b> Tabel <code>sub_kelompok_utama</code> telah diisi ulang dengan " . count($values) . " data baru.";
                return true;
            }

            throw new Exception("Gagal insert: " . mysqli_error($conn));
        }

        return false;
    } catch (Exception $e) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        echo "<b>Error:</b> " . $e->getMessage();
        return false;
    }
}

// function resetKategori($conn, $data)
// {
//     try {
//         // 1. Ambil Map ID dari kelompok_utama (Key = kode d1)
//         $map_d1 = [];
//         $res1 = mysqli_query($conn, "SELECT id, kode FROM kelompok_utama");
//         while ($row = mysqli_fetch_assoc($res1)) {
//             $map_d1[$row['kode']] = $row['id'];
//         }

//         // 2. Ambil Map ID dari sub_kelompok_utama 
//         // KEY digabung: "kelompok_utama_id . '_' . kode_d2" agar pas dan unik!
//         $map_d2 = [];
//         $res2 = mysqli_query($conn, "SELECT id, kelompok_utama_id, kode FROM sub_kelompok_utama");
//         while ($row = mysqli_fetch_assoc($res2)) {
//             $key = $row['kelompok_utama_id'] . '_' . $row['kode'];
//             $map_d2[$key] = $row['id'];
//         }

//         // 3. Matikan FK Check & Truncate tabel kategori
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
//         if (!mysqli_query($conn, "TRUNCATE TABLE kategori")) {
//             throw new Exception("Gagal melakukan TRUNCATE: " . mysqli_error($conn));
//         }
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

//         // 4. Susun Query Multi-Insert
//         $values = [];

//         foreach ($data as $item) {
//             // Penyesuaian ke indeks numerik array
//             $d1 = $item[0];
//             $d2 = $item[1];
//             $d3 = $item[2];
//             $ket = mysqli_real_escape_string($conn, $item[3]);

//             // Step A: Cari ID Kelompok Utama dulu
//             $kelompok_utama_id = isset($map_d1[$d1]) ? $map_d1[$d1] : 'NULL';

//             // Step B: Cari ID Sub Kelompok Utama yang TEPAT sesuai kelompok_utama_id & kode d2-nya
//             $key_sub = $kelompok_utama_id . '_' . $d2;
//             $sub_kelompok_utama_id = isset($map_d2[$key_sub]) ? $map_d2[$key_sub] : 'NULL';

//             $gabungan = $d1 . $d2 . $d3; // Kombinasi D1 + D2 + D3

//             // Jika struktur tabel kategori membutuhkan 5 / 6 kolom, sesuaikan di bawah ini:
//             // Opsi 1: Jika kolom 'nama_barang' masih ada di DB tapi diisi sama dengan 'keterangan'
//             $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, '$d3', '$gabungan', '$ket', null)";

//             // Opsi 2: Jika kolom 'nama_barang' sudah dihapus di DB, gunakan baris berikut:
//             // $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, '$d3', '$gabungan', '$ket')";
//         }

//         // 5. Eksekusi Query Multi-Insert
//         if (!empty($values)) {
//             $sql = "INSERT INTO kategori (kelompok_utama_id, sub_kelompok_utama_id, kode, gabungan, keterangan, nama_barang) VALUES " . implode(', ', $values);

//             if (mysqli_query($conn, $sql)) {
//                 echo "<b>Berhasil!</b> Tabel <code>kategori</code> telah diisi ulang dengan " . count($values) . " data baru.";
//                 return true;
//             } else {
//                 throw new Exception("Gagal insert: " . mysqli_error($conn));
//             }
//         } else {
//             echo "<b>Peringatan:</b> Tidak ada data valid yang dapat di-insert.";
//         }

//         return false;
//     } catch (Exception $e) {
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
//         echo "<b>Error:</b> " . $e->getMessage();
//         return false;
//     }
// }

// function resetSubKategori($conn, $data)
// {
//     try {
//         // 1. Ambil Map dari KATEGORI dengan key gabungan bertingkat "d1_d2_d3"
//         // Mengambil ID Kategori sekaligus Parent ID di atasnya (sub_kelompok & kelompok_utama)
//         $map_kategori = [];
//         $sql = "SELECT k.id AS kategori_id, 
//                        k.sub_kelompok_utama_id, 
//                        k.kelompok_utama_id, 
//                        ku.kode AS d1, 
//                        sku.kode AS d2, 
//                        k.kode AS d3 
//                 FROM kategori k
//                 JOIN sub_kelompok_utama sku ON k.sub_kelompok_utama_id = sku.id
//                 JOIN kelompok_utama ku ON k.kelompok_utama_id = ku.id";

//         $res = mysqli_query($conn, $sql);
//         while ($row = mysqli_fetch_assoc($res)) {
//             $key = $row['d1'] . '_' . $row['d2'] . '_' . $row['d3'];
//             $map_kategori[$key] = [
//                 'kategori_id'           => $row['kategori_id'],
//                 'sub_kelompok_utama_id' => $row['sub_kelompok_utama_id'],
//                 'kelompok_utama_id'     => $row['kelompok_utama_id']
//             ];
//         }

//         // 2. Matikan FK Check & Truncate tabel sub_kategori
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
//         if (!mysqli_query($conn, "TRUNCATE TABLE sub_kategori")) {
//             throw new Exception("Gagal melakukan TRUNCATE sub_kategori: " . mysqli_error($conn));
//         }
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

//         // 3. Susun Query Multi-Insert
//         $values = [];
//         $tanpa_parent = [];
//         $seen_keys = []; // Anti-Duplikasi record yang sama

//         foreach ($data as $item) {
//             // Penyesuaian ke indeks numerik array
//             $d1 = trim($item[0]);
//             $d2 = trim($item[1]);
//             $d3 = trim($item[2]);
//             $d4 = trim($item[3]);
//             $ket = mysqli_real_escape_string($conn, trim($item[4]));

//             $parent_key = $d1 . '_' . $d2 . '_' . $d3;

//             // Cek Parent Kategori
//             if (!isset($map_kategori[$parent_key])) {
//                 $tanpa_parent[] = [
//                     'd1' => $d1,
//                     'd2' => $d2,
//                     'd3' => $d3,
//                     'd4' => $d4,
//                     'keterangan' => $ket,
//                     'alasan' => "Kategori Parent ({$d1}.{$d2}.{$d3}) Tidak Ditemukan"
//                 ];
//                 continue;
//             }

//             // Mencegah Duplikasi Row
//             $full_code = $d1 . $d2 . $d3 . $d4;
//             if (isset($seen_keys[$full_code])) {
//                 continue; // Skip data duplikat
//             }
//             $seen_keys[$full_code] = true;

//             $kategori_id           = $map_kategori[$parent_key]['kategori_id'];
//             $sub_kelompok_utama_id = $map_kategori[$parent_key]['sub_kelompok_utama_id'];
//             $kelompok_utama_id     = $map_kategori[$parent_key]['kelompok_utama_id'];

//             // Opsi 1: Jika kolom 'nama_barang' masih ada di DB, samakan nilainya dengan 'keterangan'
//             $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, $kategori_id, '$d4', '$full_code', '$ket', null)";

//             // Opsi 2: Jika kolom 'nama_barang' sudah dihapus di DB, gunakan baris berikut:
//             // $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, $kategori_id, '$d4', '$full_code', '$ket')";
//         }

//         // 4. Eksekusi Multi-Insert
//         if (!empty($values)) {
//             $sql = "INSERT INTO sub_kategori (kelompok_utama_id, sub_kelompok_utama_id, kategori_id, kode, gabungan, keterangan, nama_barang) VALUES " . implode(', ', $values);

//             if (!mysqli_query($conn, $sql)) {
//                 throw new Exception("Gagal insert ke sub_kategori: " . mysqli_error($conn));
//             }
//             echo "<b>Berhasil!</b> Tabel <code>sub_kategori</code> telah diisi dengan " . count($values) . " data baru.<br>";
//         } else {
//             echo "<b>Peringatan:</b> Tidak ada data valid yang bisa dimasukkan.<br>";
//         }

//         // 5. Cetak Laporan Data Orphan / Tanpa Parent
//         if (!empty($tanpa_parent)) {
//             echo "<br><h4 style='color: red;'>⚠️ Perhatian: Ada " . count($tanpa_parent) . " Data ORPHAN (Harus Diinput Manual/Dibenahi):</h4>";
//             echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;'>";
//             echo "<tr style='background-color:#f2f2f2;'><th>D1</th><th>D2</th><th>D3</th><th>D4</th><th>Keterangan</th><th>Penyebab Orphan</th></tr>";
//             foreach ($tanpa_parent as $tp) {
//                 echo "<tr>";
//                 echo "<td>{$tp['d1']}</td><td>{$tp['d2']}</td><td>{$tp['d3']}</td><td>{$tp['d4']}</td>";
//                 echo "<td>{$tp['keterangan']}</td>";
//                 echo "<td style='color:red;'>{$tp['alasan']}</td>";
//                 echo "</tr>";
//             }
//             echo "</table>";
//         }

//         return true;
//     } catch (Exception $e) {
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
//         echo "<b>Error:</b> " . $e->getMessage();
//         return false;
//     }
// }

// function resetTurunanSubKategori($conn, $data)
// {
//     try {
//         // 1. Ambil Map dari SUB_KATEGORI dengan key gabungan bertingkat "d1_d2_d3_d4"
//         // Mengambil ID Sub Kategori sekaligus seluruh Parent ID di atasnya
//         $map_sub_kategori = [];
//         $sql = "SELECT sk.id AS sub_kategori_id, 
//                        sk.kategori_id,
//                        sk.sub_kelompok_utama_id, 
//                        sk.kelompok_utama_id, 
//                        ku.kode AS d1, 
//                        sku.kode AS d2, 
//                        k.kode AS d3,
//                        sk.kode AS d4
//                 FROM sub_kategori sk
//                 JOIN kategori k ON sk.kategori_id = k.id
//                 JOIN sub_kelompok_utama sku ON sk.sub_kelompok_utama_id = sku.id
//                 JOIN kelompok_utama ku ON sk.kelompok_utama_id = ku.id";

//         $res = mysqli_query($conn, $sql);
//         while ($row = mysqli_fetch_assoc($res)) {
//             $key = $row['d1'] . '_' . $row['d2'] . '_' . $row['d3'] . '_' . $row['d4'];
//             $map_sub_kategori[$key] = [
//                 'sub_kategori_id'       => $row['sub_kategori_id'],
//                 'kategori_id'           => $row['kategori_id'],
//                 'sub_kelompok_utama_id' => $row['sub_kelompok_utama_id'],
//                 'kelompok_utama_id'     => $row['kelompok_utama_id']
//             ];
//         }

//         // 2. Matikan FK Check & Truncate tabel turunan_sub_kategori
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
//         if (!mysqli_query($conn, "TRUNCATE TABLE turunan_sub_kategori")) {
//             throw new Exception("Gagal melakukan TRUNCATE turunan_sub_kategori: " . mysqli_error($conn));
//         }
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

//         // 3. Susun Query Multi-Insert
//         $values = [];
//         $tanpa_parent = [];
//         $seen_keys = []; // Anti-Duplikasi record yang sama

//         foreach ($data as $item) {
//             // Pemetaan indeks array numerik
//             $d1 = trim($item[0]);
//             $d2 = trim($item[1]);
//             $d3 = trim($item[2]);
//             $d4 = trim($item[3]);
//             $d5 = trim($item[4]);
//             $ket = mysqli_real_escape_string($conn, trim($item[5]));

//             $parent_key = $d1 . '_' . $d2 . '_' . $d3 . '_' . $d4;

//             // Cek Parent Sub Kategori
//             if (!isset($map_sub_kategori[$parent_key])) {
//                 $tanpa_parent[] = [
//                     'd1' => $d1,
//                     'd2' => $d2,
//                     'd3' => $d3,
//                     'd4' => $d4,
//                     'd5' => $d5,
//                     'keterangan' => $ket,
//                     'alasan' => "Sub Kategori Parent ({$d1}.{$d2}.{$d3}.{$d4}) Tidak Ditemukan"
//                 ];
//                 continue;
//             }

//             // Mencegah Duplikasi Row (D1 s/d D5)
//             $full_code = $d1 . $d2 . $d3 . $d4 . $d5;
//             if (isset($seen_keys[$full_code])) {
//                 continue; // Skip data duplikat
//             }
//             $seen_keys[$full_code] = true;

//             $sub_kategori_id       = $map_sub_kategori[$parent_key]['sub_kategori_id'];
//             $kategori_id           = $map_sub_kategori[$parent_key]['kategori_id'];
//             $sub_kelompok_utama_id = $map_sub_kategori[$parent_key]['sub_kelompok_utama_id'];
//             $kelompok_utama_id     = $map_sub_kategori[$parent_key]['kelompok_utama_id'];

//             // Opsi 1: Jika kolom 'nama_barang' masih ada di DB, samakan nilainya dengan 'keterangan'
//             $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, $kategori_id, $sub_kategori_id, '$d5', '$full_code', '$ket', null)";

//             // Opsi 2: Jika kolom 'nama_barang' sudah tidak ada di DB, gunakan baris berikut:
//             // $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, $kategori_id, $sub_kategori_id, '$d5', '$full_code', '$ket')";
//         }

//         // 4. Eksekusi Multi-Insert
//         if (!empty($values)) {
//             $sql = "INSERT INTO turunan_sub_kategori (kelompok_utama_id, sub_kelompok_utama_id, kategori_id, sub_kategori_id, kode, gabungan, keterangan, nama_barang) VALUES " . implode(', ', $values);

//             if (!mysqli_query($conn, $sql)) {
//                 throw new Exception("Gagal insert ke turunan_sub_kategori: " . mysqli_error($conn));
//             }
//             echo "<b>Berhasil!</b> Tabel <code>turunan_sub_kategori</code> telah diisi dengan " . count($values) . " data baru.<br>";
//         } else {
//             echo "<b>Peringatan:</b> Tidak ada data valid yang bisa dimasukkan.<br>";
//         }

//         // 5. Cetak Laporan Data Orphan / Tanpa Parent
//         if (!empty($tanpa_parent)) {
//             echo "<br><h4 style='color: red;'>⚠️ Perhatian: Ada " . count($tanpa_parent) . " Data ORPHAN (Harus Diinput Manual/Dibenahi):</h4>";
//             echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;'>";
//             echo "<tr style='background-color:#f2f2f2;'><th>D1</th><th>D2</th><th>D3</th><th>D4</th><th>D5</th><th>Keterangan</th><th>Penyebab Orphan</th></tr>";
//             foreach ($tanpa_parent as $tp) {
//                 echo "<tr>";
//                 echo "<td>{$tp['d1']}</td><td>{$tp['d2']}</td><td>{$tp['d3']}</td><td>{$tp['d4']}</td><td>{$tp['d5']}</td>";
//                 echo "<td>{$tp['keterangan']}</td>";
//                 echo "<td style='color:red;'>{$tp['alasan']}</td>";
//                 echo "</tr>";
//             }
//             echo "</table>";
//         }

//         return true;
//     } catch (Exception $e) {
//         mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
//         echo "<b>Error:</b> " . $e->getMessage();
//         return false;
//     }
// }

function resetKategori($conn, $data)
{
    try {
        // 1. Mapping id kelompok_utama => ['id' => id, 'kode' => kode_d1]
        $map_d1 = [];
        $res1 = mysqli_query($conn, "SELECT id, kode FROM kelompok_utama");
        if (!$res1) {
            throw new Exception("Gagal membaca kelompok_utama: " . mysqli_error($conn));
        }
        while ($row = mysqli_fetch_assoc($res1)) {
            $id_d1 = (int) $row['id'];
            $map_d1[$id_d1] = [
                'id'   => $id_d1,
                'kode' => trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode'])),
            ];
        }

        // 2. Mapping "kelompok_utama_id_kode_d2" => id sub_kelompok_utama
        $map_d2 = [];
        $res2 = mysqli_query($conn, "SELECT id, kelompok_utama_id, kode FROM sub_kelompok_utama");
        if (!$res2) {
            throw new Exception("Gagal membaca sub_kelompok_utama: " . mysqli_error($conn));
        }
        while ($row = mysqli_fetch_assoc($res2)) {
            $kode_d2 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode']));
            $key = (int) $row['kelompok_utama_id'] . '_' . $kode_d2;
            $map_d2[$key] = (int) $row['id'];
        }

        // 3. Matikan FK Check & Truncate tabel kategori
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
        if (!mysqli_query($conn, "TRUNCATE TABLE kategori")) {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
            throw new Exception("Gagal melakukan TRUNCATE: " . mysqli_error($conn));
        }
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

        // 4. Susun Query Multi-Insert
        $values = [];
        foreach ($data as $item) {
            $raw_d1 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[0] ?? '')));
            $d2     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[1] ?? '')));
            $d3     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[2] ?? '')));
            $ket    = mysqli_real_escape_string($conn, trim((string) ($item[3] ?? '')));

            if ($raw_d1 === '' && $d2 === '' && $d3 === '') {
                continue;
            }

            $id_d1 = (int) preg_replace('/\D/', '', $raw_d1);
            if (!isset($map_d1[$id_d1])) {
                continue;
            }

            $kelompok_utama_id = $map_d1[$id_d1]['id'];
            $kode_d1           = $map_d1[$id_d1]['kode'];

            $key_sub = $kelompok_utama_id . '_' . $d2;
            if (!isset($map_d2[$key_sub])) {
                continue;
            }

            $sub_kelompok_utama_id = $map_d2[$key_sub];
            $gabungan              = $kode_d1 . $d2 . $d3;

            $d3_esc       = mysqli_real_escape_string($conn, $d3);
            $gabungan_esc = mysqli_real_escape_string($conn, $gabungan);

            $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, '$d3_esc', '$gabungan_esc', '$ket', null)";
        }

        // 5. Eksekusi Query Multi-Insert
        if (!empty($values)) {
            $sql = "INSERT INTO kategori (kelompok_utama_id, sub_kelompok_utama_id, kode, gabungan, keterangan, nama_barang) VALUES " . implode(', ', $values);

            if (mysqli_query($conn, $sql)) {
                echo "<b>Berhasil!</b> Tabel <code>kategori</code> telah diisi ulang dengan " . count($values) . " data baru.";
                return true;
            }

            throw new Exception("Gagal insert: " . mysqli_error($conn));
        }

        echo "<b>Peringatan:</b> Tidak ada data valid yang dapat di-insert.";
        return false;
    } catch (Exception $e) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        echo "<b>Error:</b> " . $e->getMessage();
        return false;
    }
}

function resetSubKategori($conn, $data)
{
    try {
        // 1. Ambil Map kategori berdasarkan "kelompok_utama_id_kode_d2_kode_d3"
        $map_kategori = [];
        $sql = "SELECT k.id AS kategori_id,
                       k.sub_kelompok_utama_id,
                       k.kelompok_utama_id,
                       ku.kode AS kode_d1,
                       sku.kode AS kode_d2,
                       k.kode AS kode_d3
                FROM kategori k
                JOIN sub_kelompok_utama sku ON k.sub_kelompok_utama_id = sku.id
                JOIN kelompok_utama ku ON k.kelompok_utama_id = ku.id";

        $res = mysqli_query($conn, $sql);
        if (!$res) {
            throw new Exception("Gagal membaca data kategori: " . mysqli_error($conn));
        }
        while ($row = mysqli_fetch_assoc($res)) {
            $kd1 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode_d1']));
            $kd2 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode_d2']));
            $kd3 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode_d3']));

            $key = (int) $row['kelompok_utama_id'] . '_' . $kd2 . '_' . $kd3;
            $map_kategori[$key] = [
                'kategori_id'           => (int) $row['kategori_id'],
                'sub_kelompok_utama_id' => (int) $row['sub_kelompok_utama_id'],
                'kelompok_utama_id'     => (int) $row['kelompok_utama_id'],
                'kode_d1'               => $kd1,
                'kode_d2'               => $kd2,
                'kode_d3'               => $kd3,
            ];
        }

        // 2. Matikan FK Check & Truncate tabel sub_kategori
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
        if (!mysqli_query($conn, "TRUNCATE TABLE sub_kategori")) {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
            throw new Exception("Gagal melakukan TRUNCATE sub_kategori: " . mysqli_error($conn));
        }
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

        // 3. Susun Query Multi-Insert
        $values       = [];
        $tanpa_parent = [];
        $seen_keys    = [];

        foreach ($data as $item) {
            $raw_d1 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[0] ?? '')));
            $d2     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[1] ?? '')));
            $d3     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[2] ?? '')));
            $d4     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[3] ?? '')));
            $ket    = mysqli_real_escape_string($conn, trim((string) ($item[4] ?? '')));

            if ($raw_d1 === '' && $d2 === '' && $d3 === '' && $d4 === '') {
                continue;
            }

            $id_d1      = (int) preg_replace('/\D/', '', $raw_d1);
            $parent_key = $id_d1 . '_' . $d2 . '_' . $d3;

            if (!isset($map_kategori[$parent_key])) {
                $tanpa_parent[] = [
                    'd1'         => $raw_d1,
                    'd2'         => $d2,
                    'd3'         => $d3,
                    'd4'         => $d4,
                    'keterangan' => $ket,
                    'alasan'     => "Kategori Parent (ID D1: {$id_d1}, D2: {$d2}, D3: {$d3}) Tidak Ditemukan",
                ];
                continue;
            }

            $parent                = $map_kategori[$parent_key];
            $kategori_id           = $parent['kategori_id'];
            $sub_kelompok_utama_id = $parent['sub_kelompok_utama_id'];
            $kelompok_utama_id     = $parent['kelompok_utama_id'];
            $gabungan              = $parent['kode_d1'] . $parent['kode_d2'] . $parent['kode_d3'] . $d4;

            if (isset($seen_keys[$gabungan])) {
                continue;
            }
            $seen_keys[$gabungan] = true;

            $d4_esc       = mysqli_real_escape_string($conn, $d4);
            $gabungan_esc = mysqli_real_escape_string($conn, $gabungan);

            $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, $kategori_id, '$d4_esc', '$gabungan_esc', '$ket', null)";
        }

        // 4. Eksekusi Multi-Insert
        if (!empty($values)) {
            $sql = "INSERT INTO sub_kategori (kelompok_utama_id, sub_kelompok_utama_id, kategori_id, kode, gabungan, keterangan, nama_barang) VALUES " . implode(', ', $values);

            if (!mysqli_query($conn, $sql)) {
                throw new Exception("Gagal insert ke sub_kategori: " . mysqli_error($conn));
            }
            echo "<b>Berhasil!</b> Tabel <code>sub_kategori</code> telah diisi dengan " . count($values) . " data baru.<br>";
        } else {
            echo "<b>Peringatan:</b> Tidak ada data valid yang bisa dimasukkan.<br>";
        }

        // 5. Cetak Laporan Data Orphan / Tanpa Parent
        if (!empty($tanpa_parent)) {
            echo "<br><h4 style='color: red;'>⚠️ Perhatian: Ada " . count($tanpa_parent) . " Data ORPHAN (Harus Diinput Manual/Dibenahi):</h4>";
            echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;'>";
            echo "<tr style='background-color:#f2f2f2;'><th>D1</th><th>D2</th><th>D3</th><th>D4</th><th>Keterangan</th><th>Penyebab Orphan</th></tr>";
            foreach ($tanpa_parent as $tp) {
                echo "<tr>";
                echo "<td>{$tp['d1']}</td><td>{$tp['d2']}</td><td>{$tp['d3']}</td><td>{$tp['d4']}</td>";
                echo "<td>{$tp['keterangan']}</td>";
                echo "<td style='color:red;'>{$tp['alasan']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        return true;
    } catch (Exception $e) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        echo "<b>Error:</b> " . $e->getMessage();
        return false;
    }
}

function resetTurunanSubKategori($conn, $data)
{
    try {
        // 1. Ambil Map sub_kategori berdasarkan "kelompok_utama_id_kode_d2_kode_d3_kode_d4"
        $map_sub_kategori = [];
        $sql = "SELECT sk.id AS sub_kategori_id,
                       sk.kategori_id,
                       sk.sub_kelompok_utama_id,
                       sk.kelompok_utama_id,
                       ku.kode AS kode_d1,
                       sku.kode AS kode_d2,
                       k.kode AS kode_d3,
                       sk.kode AS kode_d4
                FROM sub_kategori sk
                JOIN kategori k ON sk.kategori_id = k.id
                JOIN sub_kelompok_utama sku ON sk.sub_kelompok_utama_id = sku.id
                JOIN kelompok_utama ku ON sk.kelompok_utama_id = ku.id";

        $res = mysqli_query($conn, $sql);
        if (!$res) {
            throw new Exception("Gagal membaca data sub_kategori: " . mysqli_error($conn));
        }
        while ($row = mysqli_fetch_assoc($res)) {
            $kd1 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode_d1']));
            $kd2 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode_d2']));
            $kd3 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode_d3']));
            $kd4 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode_d4']));

            $key = (int) $row['kelompok_utama_id'] . '_' . $kd2 . '_' . $kd3 . '_' . $kd4;
            $map_sub_kategori[$key] = [
                'sub_kategori_id'       => (int) $row['sub_kategori_id'],
                'kategori_id'           => (int) $row['kategori_id'],
                'sub_kelompok_utama_id' => (int) $row['sub_kelompok_utama_id'],
                'kelompok_utama_id'     => (int) $row['kelompok_utama_id'],
                'kode_d1'               => $kd1,
                'kode_d2'               => $kd2,
                'kode_d3'               => $kd3,
                'kode_d4'               => $kd4,
            ];
        }

        // 2. Matikan FK Check & Truncate tabel turunan_sub_kategori
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
        if (!mysqli_query($conn, "TRUNCATE TABLE turunan_sub_kategori")) {
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
            throw new Exception("Gagal melakukan TRUNCATE turunan_sub_kategori: " . mysqli_error($conn));
        }
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");

        // 3. Susun Query Multi-Insert
        $values       = [];
        $tanpa_parent = [];
        $seen_keys    = [];

        foreach ($data as $item) {
            $raw_d1 = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[0] ?? '')));
            $d2     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[1] ?? '')));
            $d3     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[2] ?? '')));
            $d4     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[3] ?? '')));
            $d5     = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) ($item[4] ?? '')));
            $ket    = mysqli_real_escape_string($conn, trim((string) ($item[5] ?? '')));

            if ($raw_d1 === '' && $d2 === '' && $d3 === '' && $d4 === '' && $d5 === '') {
                continue;
            }

            $id_d1      = (int) preg_replace('/\D/', '', $raw_d1);
            $parent_key = $id_d1 . '_' . $d2 . '_' . $d3 . '_' . $d4;

            if (!isset($map_sub_kategori[$parent_key])) {
                $tanpa_parent[] = [
                    'd1'         => $raw_d1,
                    'd2'         => $d2,
                    'd3'         => $d3,
                    'd4'         => $d4,
                    'd5'         => $d5,
                    'keterangan' => $ket,
                    'alasan'     => "Sub Kategori Parent (ID D1: {$id_d1}, D2: {$d2}, D3: {$d3}, D4: {$d4}) Tidak Ditemukan",
                ];
                continue;
            }

            $parent                = $map_sub_kategori[$parent_key];
            $sub_kategori_id       = $parent['sub_kategori_id'];
            $kategori_id           = $parent['kategori_id'];
            $sub_kelompok_utama_id = $parent['sub_kelompok_utama_id'];
            $kelompok_utama_id     = $parent['kelompok_utama_id'];
            $gabungan              = $parent['kode_d1'] . $parent['kode_d2'] . $parent['kode_d3'] . $parent['kode_d4'] . $d5;

            if (isset($seen_keys[$gabungan])) {
                continue;
            }
            $seen_keys[$gabungan] = true;

            $d5_esc       = mysqli_real_escape_string($conn, $d5);
            $gabungan_esc = mysqli_real_escape_string($conn, $gabungan);

            $values[] = "($kelompok_utama_id, $sub_kelompok_utama_id, $kategori_id, $sub_kategori_id, '$d5_esc', '$gabungan_esc', '$ket', null)";
        }

        // 4. Eksekusi Multi-Insert
        if (!empty($values)) {
            $sql = "INSERT INTO turunan_sub_kategori (kelompok_utama_id, sub_kelompok_utama_id, kategori_id, sub_kategori_id, kode, gabungan, keterangan, nama_barang) VALUES " . implode(', ', $values);

            if (!mysqli_query($conn, $sql)) {
                throw new Exception("Gagal insert ke turunan_sub_kategori: " . mysqli_error($conn));
            }
            echo "<b>Berhasil!</b> Tabel <code>turunan_sub_kategori</code> telah diisi dengan " . count($values) . " data baru.<br>";
        } else {
            echo "<b>Peringatan:</b> Tidak ada data valid yang bisa dimasukkan.<br>";
        }

        // 5. Cetak Laporan Data Orphan / Tanpa Parent
        if (!empty($tanpa_parent)) {
            echo "<br><h4 style='color: red;'>⚠️ Perhatian: Ada " . count($tanpa_parent) . " Data ORPHAN (Harus Diinput Manual/Dibenahi):</h4>";
            echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;'>";
            echo "<tr style='background-color:#f2f2f2;'><th>D1</th><th>D2</th><th>D3</th><th>D4</th><th>D5</th><th>Keterangan</th><th>Penyebab Orphan</th></tr>";
            foreach ($tanpa_parent as $tp) {
                echo "<tr>";
                echo "<td>{$tp['d1']}</td><td>{$tp['d2']}</td><td>{$tp['d3']}</td><td>{$tp['d4']}</td><td>{$tp['d5']}</td>";
                echo "<td>{$tp['keterangan']}</td>";
                echo "<td style='color:red;'>{$tp['alasan']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        return true;
    } catch (Exception $e) {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        echo "<b>Error:</b> " . $e->getMessage();
        return false;
    }
}


// Panggil function
resetKelompokUtama($conn, $kelompok_utama);
resetSubKelompokUtama($conn, $sub_kelompok_utama);
resetKategori($conn, $kategori);
resetSubKategori($conn, $sub_kategori);
resetTurunanSubKategori($conn, $turunan_sub_kategori);
$aturan_digit_new = prosesAturanDigit($aturan_digit, $conn);
resetAturanDigit($conn, $aturan_digit_new);