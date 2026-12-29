<?php

namespace App\Filament\Resources\PerformanceEvaluations\Schemas;

use App\Enums\EntityCode;
use App\Models\Employee;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PerformanceEvaluationForm
{
    /**
     * @return array<string, array{label: string, criteria: array<int, array{criterion_name: string, weight_percentage: int, score: int, remarks: string}>}>
     */
    public static function kpiTemplates(): array
    {
        return [
            'general' => [
                'label' => 'General — Core Employee Competencies',
                'criteria' => [
                    ['criterion_name' => 'Work Quality & Accuracy', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Productivity & Timeliness', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Teamwork & Communication', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Attendance & Punctuality', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                ],
            ],
            'stc' => [
                'label' => 'STC — Technical Trainer / Assessor',
                'criteria' => [
                    ['criterion_name' => 'TESDA Competency Delivery', 'weight_percentage' => 30, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Lesson & Assessment Preparation', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Trainee Compliance & Workshop Safety', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Documentation & Punctuality', 'weight_percentage' => 20, 'score' => 85, 'remarks' => ''],
                ],
            ],
            'knoah' => [
                'label' => 'Knoah Mari — Operations & Client Support',
                'criteria' => [
                    ['criterion_name' => 'SLA & Turnaround Compliance', 'weight_percentage' => 30, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Output Quality & Accuracy', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Client Communication & Responsiveness', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Process Adherence & Attendance', 'weight_percentage' => 20, 'score' => 85, 'remarks' => ''],
                ],
            ],
            'redgoose' => [
                'label' => 'Red Goose — Hospitality & Restaurant Operations',
                'criteria' => [
                    ['criterion_name' => 'Guest Service & Speed of Service', 'weight_percentage' => 30, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Food Safety & Area Cleanliness', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Order & Cash Handling Accuracy', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Shift Reliability & Teamwork', 'weight_percentage' => 20, 'score' => 85, 'remarks' => ''],
                ],
            ],
            'petc' => [
                'label' => 'PETC — Emission Testing Operations',
                'criteria' => [
                    ['criterion_name' => 'Testing Accuracy & Equipment Calibration', 'weight_percentage' => 30, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'DOTr / LTO Regulatory Compliance', 'weight_percentage' => 30, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Customer Turnaround & Courtesy', 'weight_percentage' => 20, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Bay Safety & Attendance', 'weight_percentage' => 20, 'score' => 85, 'remarks' => ''],
                ],
            ],
            'supervisor' => [
                'label' => 'Supervisory / Leadership Role',
                'criteria' => [
                    ['criterion_name' => 'Team Execution & Target Attainment', 'weight_percentage' => 30, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Coaching, Delegation & Morale', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Reporting & Policy Governance', 'weight_percentage' => 25, 'score' => 85, 'remarks' => ''],
                    ['criterion_name' => 'Decision-Making & Accountability', 'weight_percentage' => 20, 'score' => 85, 'remarks' => ''],
                ],
            ],
        ];
    }

    /**
     * @param  array<int|string, array<string, mixed>>  $criteria
     */
    public static function calculateWeightedScore(array $criteria): float
    {
        $totalWeight = 0.0;
        $weightedSum = 0.0;

        foreach ($criteria as $row) {
            $weight = (float) ($row['weight_percentage'] ?? 0);
            $score = (float) ($row['score'] ?? 0);
            if ($weight > 0) {
                $totalWeight += $weight;
                $weightedSum += ($weight * $score);
            }
        }

        if ($totalWeight <= 0) {
            return 0.0;
        }

        return round($weightedSum / $totalWeight, 2);
    }

    public static function templateKeyForEmployee(?int $employeeId): string
    {
        if (! $employeeId) {
            return 'general';
        }

        $code = Employee::withoutGlobalScopes()
            ->with('entity')
            ->find($employeeId)
            ?->entity
            ?->code;

        return match ($code) {
            EntityCode::Stc->value => 'stc',
            EntityCode::KnoahMari->value => 'knoah',
            EntityCode::RedGoose->value => 'redgoose',
            EntityCode::Petc->value => 'petc',
            default => 'general',
        };
    }

    public static function configure(Schema $schema): Schema
    {
        $templates = self::kpiTemplates();

        return $schema->components([
            Group::make([
                Section::make('Appraisal Form & Target')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('evaluation_period_id')
                                ->label('Evaluation Period')
                                ->relationship('evaluationPeriod', 'name')
                                ->required(),
                            Select::make('employee_id')
                                ->label('Ratee / Employee')
                                ->options(fn () => Employee::query()->orderBy('last_name')->get()->pluck('full_name', 'id'))
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(function (?int $state, Set $set, string $operation) use ($templates): void {
                                    if ($operation !== 'create' || ! $state) {
                                        return;
                                    }

                                    $templateKey = self::templateKeyForEmployee($state);
                                    $criteria = $templates[$templateKey]['criteria'] ?? $templates['general']['criteria'];

                                    $set('kpi_template', $templateKey);
                                    $set('criteria', $criteria);
                                    $set('score', self::calculateWeightedScore($criteria));
                                })
                                ->required(),
                            Select::make('evaluation_type')
                                ->label('Review Type')
                                ->options([
                                    'regular_kpi' => 'Regular Periodic KPI Review',
                                    'probation_review' => '5th Month Regularization / Probation Review',
                                ])
                                ->default('regular_kpi')
                                ->required(),
                            Select::make('evaluator_id')
                                ->label('Evaluator / Supervisor')
                                ->relationship('evaluator', 'name')
                                ->default(auth()->id())
                                ->required(),
                            Select::make('status')
                                ->label('Appraisal Status')
                                ->options([
                                    'Draft' => 'Draft',
                                    'Submitted' => 'Submitted for HR Audit',
                                    'Approved' => 'Approved & Finalized',
                                ])
                                ->default('Submitted')
                                ->required(),
                            TextInput::make('score')
                                ->label('Overall Average Score (0-100)')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->default(85)
                                ->required()
                                ->suffix('pts'),
                        ]),
                    ]),

                Section::make('Key Performance Indicators (KPIs) & Criteria')
                    ->description('Auto-loads based on the employee\'s company, or pick any KPI template below and customize.')
                    ->schema([
                        Select::make('kpi_template')
                            ->label('KPI Template')
                            ->options(collect($templates)->mapWithKeys(fn (array $tpl, string $key): array => [$key => $tpl['label']])->all())
                            ->default('general')
                            ->dehydrated(false)
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set) use ($templates): void {
                                if (! $state || ! isset($templates[$state])) {
                                    return;
                                }

                                $criteria = $templates[$state]['criteria'];
                                $set('criteria', $criteria);
                                $set('score', self::calculateWeightedScore($criteria));
                            }),
                        Repeater::make('criteria')
                            ->relationship('criteria')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set): void {
                                $criteria = $get('criteria');
                                if (is_array($criteria) && $criteria !== []) {
                                    $set('score', self::calculateWeightedScore($criteria));
                                }
                            })
                            ->schema([
                                TextInput::make('criterion_name')
                                    ->label('Performance Competency / Metric')
                                    ->required()
                                    ->columnSpan(2),
                                TextInput::make('weight_percentage')
                                    ->label('Weight')
                                    ->numeric()
                                    ->default(25)
                                    ->live(onBlur: true)
                                    ->suffix('%'),
                                TextInput::make('score')
                                    ->label('Score (0-100)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->default(85)
                                    ->live(onBlur: true),
                                TextInput::make('remarks')
                                    ->label('Remarks / Observable Behavior')
                                    ->columnSpanFull(),
                            ])
                            ->columns(4)
                            ->default($templates['general']['criteria'])
                            ->defaultItems(4)
                            ->addActionLabel('Add Evaluation Metric'),
                    ]),

                Section::make('Qualitative Feedback')
                    ->schema([
                        Grid::make(2)->schema([
                            Textarea::make('strengths')
                                ->label('Key Strengths & Notable Accomplishments')
                                ->rows(3),
                            Textarea::make('improvements')
                                ->label('Areas for Growth & Action Plan')
                                ->rows(3),
                            Textarea::make('supervisor_comments')
                                ->label('Supervisor Summary Recommendation')
                                ->rows(2)
                                ->columnSpanFull(),
                        ]),
                    ]),
            ]),
        ]);
    }
}
