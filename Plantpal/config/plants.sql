-- Create plants table
CREATE TABLE IF NOT EXISTS plants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    common_name VARCHAR(100) NOT NULL,
    scientific_name VARCHAR(100) NOT NULL,
    category ENUM('Herb', 'Indoor', 'Flowering', 'Tree', 'Grass', 'Vegetable', 'Succulent') NOT NULL,
    plant_type ENUM('Indoor', 'Outdoor', 'Both') NOT NULL,
    watering_requirements TEXT NOT NULL,
    light_requirements TEXT NOT NULL,
    temperature_preferences TEXT NOT NULL,
    soil_type TEXT NOT NULL,
    fertilization_needs TEXT NOT NULL,
    common_problems TEXT NOT NULL,
    propagation_methods TEXT NOT NULL,
    growth_rate TEXT NOT NULL,
    special_care TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Herbs
INSERT INTO plants (common_name, scientific_name, category, plant_type, watering_requirements, light_requirements, temperature_preferences, soil_type, fertilization_needs, common_problems, propagation_methods, growth_rate, special_care) VALUES
('Basil', 'Ocimum basilicum', 'Herb', 'Both', 'Keep soil consistently moist but not waterlogged', 'Full sun to partial shade', '70-80°F (21-27°C)', 'Well-draining, rich organic soil', 'Monthly balanced fertilizer during growing season', 'Leaf spots, downy mildew, aphids', 'Seeds, cuttings', 'Fast, 1-2 feet', 'Pinch off flower buds to promote leaf growth'),
('Mint', 'Mentha spp.', 'Herb', 'Both', 'Regular watering, keep soil moist', 'Full sun to partial shade', '65-70°F (18-21°C)', 'Rich, moist soil', 'Light feeding with balanced fertilizer', 'Rust, powdery mildew, spider mites', 'Division, runners', 'Fast, invasive growth', 'Contain roots to prevent spreading'),
('Cilantro', 'Coriandrum sativum', 'Herb', 'Both', 'Moderate watering, keep soil moist', 'Full sun to partial shade', '60-75°F (15-24°C)', 'Well-draining, fertile soil', 'Light feeding every 4-6 weeks', 'Bolting, leaf spots, powdery mildew', 'Seeds', 'Fast, 1-2 feet', 'Succession planting every 2-3 weeks'),
('Parsley', 'Petroselinum crispum', 'Herb', 'Both', 'Regular watering, keep soil moist', 'Full sun to partial shade', '60-75°F (15-24°C)', 'Rich, well-draining soil', 'Monthly balanced fertilizer', 'Leaf spot, root rot, carrot fly', 'Seeds', 'Moderate, 1-2 feet', 'Protect from extreme heat'),
('Dill', 'Anethum graveolens', 'Herb', 'Both', 'Moderate watering, consistent moisture', 'Full sun', '65-75°F (18-24°C)', 'Well-draining, fertile soil', 'Light feeding during growing season', 'Aphids, leaf spots, bolting', 'Seeds', 'Fast, 2-4 feet', 'Provide support for tall plants'),
('Rosemary', 'Rosmarinus officinalis', 'Herb', 'Both', 'Allow soil to dry between waterings', 'Full sun', '60-70°F (15-21°C)', 'Well-draining, sandy soil', 'Light feeding in spring', 'Root rot, powdery mildew, spider mites', 'Cuttings', 'Slow to moderate, 2-4 feet', 'Good air circulation, prune regularly'),
('Thyme', 'Thymus vulgaris', 'Herb', 'Both', 'Allow soil to dry between waterings', 'Full sun', '60-70°F (15-21°C)', 'Well-draining, sandy soil', 'Minimal fertilizer needed', 'Root rot, spider mites', 'Seeds, cuttings, division', 'Slow to moderate, 6-12 inches', 'Trim after flowering'),
('Sage', 'Salvia officinalis', 'Herb', 'Both', 'Moderate watering, allow to dry slightly', 'Full sun', '60-70°F (15-21°C)', 'Well-draining, sandy soil', 'Light feeding in spring', 'Powdery mildew, root rot', 'Seeds, cuttings', 'Moderate, 1-2 feet', 'Prune in spring, good air circulation'),
('Oregano', 'Origanum vulgare', 'Herb', 'Both', 'Allow soil to dry between waterings', 'Full sun', '60-75°F (15-24°C)', 'Well-draining, sandy soil', 'Minimal fertilizer needed', 'Spider mites, root rot', 'Seeds, cuttings, division', 'Moderate, 1-2 feet', 'Trim regularly to prevent woody growth'),
('Chives', 'Allium schoenoprasum', 'Herb', 'Both', 'Keep soil consistently moist', 'Full sun to partial shade', '60-70°F (15-21°C)', 'Rich, well-draining soil', 'Monthly balanced fertilizer', 'Thrips, onion flies', 'Division, seeds', 'Fast, 12-18 inches', 'Cut back regularly to promote new growth');

-- Indoor Plants
INSERT INTO plants (common_name, scientific_name, category, plant_type, watering_requirements, light_requirements, temperature_preferences, soil_type, fertilization_needs, common_problems, propagation_methods, growth_rate, special_care) VALUES
('Spider Plant', 'Chlorophytum comosum', 'Indoor', 'Indoor', 'Allow top soil to dry between waterings', 'Bright indirect light', '60-75°F (15-24°C)', 'Well-draining potting mix', 'Monthly during growing season', 'Brown tips, root rot', 'Plantlets, division', 'Fast, trailing', 'Remove brown tips, moderate humidity'),
('Snake Plant', 'Sansevieria trifasciata', 'Indoor', 'Indoor', 'Allow soil to dry completely', 'Low to bright indirect light', '70-90°F (21-32°C)', 'Well-draining, sandy mix', 'Minimal fertilizer needed', 'Root rot, mealybugs', 'Division, leaf cuttings', 'Slow, 2-4 feet', 'Avoid overwatering'),
('Peace Lily', 'Spathiphyllum', 'Indoor', 'Indoor', 'Keep soil consistently moist', 'Low to bright indirect light', '65-80°F (18-27°C)', 'Well-draining potting mix', 'Monthly during growing season', 'Brown tips, yellow leaves', 'Division', 'Moderate, 1-4 feet', 'Maintain humidity'),
('Pothos', 'Epipremnum aureum', 'Indoor', 'Indoor', 'Allow top soil to dry', 'Low to bright indirect light', '60-80°F (15-27°C)', 'Well-draining potting mix', 'Monthly during growing season', 'Yellow leaves, root rot', 'Stem cuttings', 'Fast, trailing', 'Prune to control growth'),
('ZZ Plant', 'Zamioculcas zamiifolia', 'Indoor', 'Indoor', 'Allow soil to dry completely', 'Low to bright indirect light', '65-75°F (18-24°C)', 'Well-draining potting mix', 'Minimal fertilizer needed', 'Yellow leaves, root rot', 'Division, leaf cuttings', 'Slow, 2-3 feet', 'Very drought tolerant');

-- Flowering Plants
INSERT INTO plants (common_name, scientific_name, category, plant_type, watering_requirements, light_requirements, temperature_preferences, soil_type, fertilization_needs, common_problems, propagation_methods, growth_rate, special_care) VALUES
('Rose', 'Rosa spp.', 'Flowering', 'Outdoor', 'Regular deep watering', 'Full sun', '60-70°F (15-21°C)', 'Rich, well-draining soil', 'Monthly during blooming', 'Black spot, aphids', 'Cuttings, grafting', 'Moderate, varies', 'Regular pruning, winter protection'),
('Hibiscus', 'Hibiscus rosa-sinensis', 'Flowering', 'Both', 'Keep soil consistently moist', 'Full sun', '60-85°F (15-29°C)', 'Rich, well-draining soil', 'Weekly during blooming', 'Yellow leaves, aphids', 'Cuttings', 'Fast, 4-8 feet', 'Regular pruning'),
('Marigold', 'Tagetes spp.', 'Flowering', 'Outdoor', 'Moderate watering', 'Full sun', '70-75°F (21-24°C)', 'Well-draining soil', 'Monthly balanced fertilizer', 'Spider mites, root rot', 'Seeds', 'Fast, 6-24 inches', 'Deadhead regularly');

-- Trees & Shrubs
INSERT INTO plants (common_name, scientific_name, category, plant_type, watering_requirements, light_requirements, temperature_preferences, soil_type, fertilization_needs, common_problems, propagation_methods, growth_rate, special_care) VALUES
('Maple Tree', 'Acer spp.', 'Tree', 'Outdoor', 'Regular watering until established', 'Full sun to partial shade', 'Varies by species', 'Well-draining, rich soil', 'Spring fertilization', 'Leaf scorch, verticillium wilt', 'Seeds, grafting', 'Moderate to fast', 'Regular pruning'),
('Oak Tree', 'Quercus spp.', 'Tree', 'Outdoor', 'Deep watering when young', 'Full sun', 'Varies by species', 'Well-draining soil', 'Minimal once established', 'Oak wilt, leaf miners', 'Seeds', 'Slow to moderate', 'Protect from construction damage');

-- Vegetables
INSERT INTO plants (common_name, scientific_name, category, plant_type, watering_requirements, light_requirements, temperature_preferences, soil_type, fertilization_needs, common_problems, propagation_methods, growth_rate, special_care) VALUES
('Tomato', 'Solanum lycopersicum', 'Vegetable', 'Outdoor', 'Regular consistent watering', 'Full sun', '65-85°F (18-29°C)', 'Rich, well-draining soil', 'Regular balanced fertilizer', 'Blight, blossom end rot', 'Seeds, cuttings', 'Fast, varies', 'Support required, pruning'),
('Potato', 'Solanum tuberosum', 'Vegetable', 'Outdoor', 'Consistent moisture', 'Full sun', '60-70°F (15-21°C)', 'Loose, well-draining soil', 'High phosphorus fertilizer', 'Blight, scab', 'Seed potatoes', 'Fast, underground', 'Hilling, avoid sunlight on tubers');

-- Succulents
INSERT INTO plants (common_name, scientific_name, category, plant_type, watering_requirements, light_requirements, temperature_preferences, soil_type, fertilization_needs, common_problems, propagation_methods, growth_rate, special_care) VALUES
('Echeveria', 'Echeveria spp.', 'Succulent', 'Both', 'Allow soil to dry completely', 'Bright indirect to full sun', '65-80°F (18-27°C)', 'Well-draining cactus mix', 'Minimal during growing season', 'Root rot, mealybugs', 'Leaf propagation, offsets', 'Slow', 'Protect from frost'),
('Haworthia', 'Haworthia spp.', 'Succulent', 'Indoor', 'Sparse watering', 'Bright indirect light', '65-75°F (18-24°C)', 'Well-draining cactus mix', 'Minimal fertilizer', 'Root rot, sunburn', 'Offsets', 'Very slow', 'Protect from direct sun');

-- Continue with more INSERT statements for the remaining plants... 