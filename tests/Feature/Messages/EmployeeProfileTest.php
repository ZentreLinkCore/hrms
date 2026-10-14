<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * GET /employee-profile/{id}: the colleague card shows the employee's direct supervisor, who must be the
 * approver the approval flow would use for that employee's unit and position, and nobody when the flow
 * has none for them.
 */
class EmployeeProfileTest extends MessagesFeatureTestCase
{
    private const URL = '/api/employee/messages/employee-profile/';

    private int $unitId;
    private int $analystPositionId;
    private int $clerkPositionId;
    private int $headPositionId;

    private Account $viewer;

    protected function setUp(): void
    {
        parent::setUp();

        $now = now();
        $this->unitId = (int) DB::table('units')->insertGetId(['name' => 'Finance', 'unittype' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $this->analystPositionId = (int) DB::table('positions')->insertGetId(['name' => 'ANALYST', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $this->clerkPositionId = (int) DB::table('positions')->insertGetId(['name' => 'CLERK', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $this->headPositionId = (int) DB::table('positions')->insertGetId(['name' => 'FINANCE HEAD', 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);

        $this->viewer = $this->makeAccount();
    }

    private function employee(string $fname, string $lname, ?int $positionId, ?int $unitId): Account
    {
        $account = $this->makeAccount(['fname' => $fname, 'lname' => $lname]);
        DB::table('accountjob')->insert([
            'idacct' => $account->id, 'posid' => $positionId, 'unitid' => $unitId,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return $account;
    }

    /** An approver matrix of the unit for the positions, with the approvers in the order given. */
    private function matrix(array $positionIds, array $approvers, int $status = 1, ?int $unitId = null): int
    {
        $matrixId = (int) DB::table('approver_matrix')->insertGetId([
            'unitid' => $unitId ?? $this->unitId, 'lvlid' => 0, 'posid' => json_encode($positionIds),
            'status' => $status, 'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach (array_values($approvers) as $i => $approver) {
            DB::table('approver_list')->insert([
                'approver_matrix_id' => $matrixId, 'sort' => $i + 1, 'idacct' => $approver->id,
                'status' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        return $matrixId;
    }

    private function profile(int $id)
    {
        return $this->actingAs($this->viewer, 'sanctum')->getJson(self::URL . $id);
    }

    #[Test]
    public function an_employee_whose_position_is_in_no_matrix_gets_no_reporting_manager(): void
    {
        $analyst = $this->employee('Ana', 'Lyst', $this->analystPositionId, $this->unitId);
        $head = $this->employee('Hedda', 'Head', $this->headPositionId, $this->unitId);
        // The unit has a matrix, but for clerks: the approval flow would refuse an analyst, so the card shows nobody.
        $this->matrix([$this->clerkPositionId], [$head]);

        $this->profile($analyst->id)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.reportingManager', null)
            ->assertJsonPath('data.jobTitle', 'ANALYST')
            ->assertJsonPath('data.department', 'Finance');
    }

    #[Test]
    public function an_employee_whose_position_is_in_a_matrix_gets_the_first_approver_of_that_matrix(): void
    {
        $analyst = $this->employee('Ana', 'Lyst', $this->analystPositionId, $this->unitId);
        $head = $this->employee('Hedda', 'Head', $this->headPositionId, $this->unitId);
        $director = $this->employee('Dirk', 'Director', $this->headPositionId, $this->unitId);
        // A matrix for other positions first, so the position match decides, not the unit alone.
        $this->matrix([$this->clerkPositionId], [$director]);
        $this->matrix([$this->analystPositionId, $this->clerkPositionId], [$head, $director]);

        $this->profile($analyst->id)
            ->assertOk()
            ->assertJsonPath('data.reportingManager', 'Head, Hedda (Finance Head)');
    }

    #[Test]
    public function an_inactive_matrix_is_ignored(): void
    {
        $analyst = $this->employee('Ana', 'Lyst', $this->analystPositionId, $this->unitId);
        $head = $this->employee('Hedda', 'Head', $this->headPositionId, $this->unitId);
        $this->matrix([$this->analystPositionId], [$head], 0);

        $this->profile($analyst->id)->assertOk()->assertJsonPath('data.reportingManager', null);
    }

    #[Test]
    public function an_employee_of_another_unit_does_not_get_this_units_approver(): void
    {
        $now = now();
        $otherUnit = (int) DB::table('units')->insertGetId(['name' => 'Sales', 'unittype' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $analyst = $this->employee('Ana', 'Lyst', $this->analystPositionId, $otherUnit);
        $head = $this->employee('Hedda', 'Head', $this->headPositionId, $this->unitId);
        $this->matrix([$this->analystPositionId], [$head]);

        $this->profile($analyst->id)->assertOk()->assertJsonPath('data.reportingManager', null);
    }

    #[Test]
    public function an_account_without_a_job_record_still_gets_a_card_with_no_manager(): void
    {
        $plain = $this->makeAccount(['fname' => 'Pat', 'lname' => 'Plain', 'email' => 'pat@example.test']);

        $this->profile($plain->id)
            ->assertOk()
            ->assertJsonPath('data.reportingManager', null)
            ->assertJsonPath('data.employmentStatus', 'Active')
            ->assertJsonPath('data.email', 'pat@example.test')
            ->assertJsonStructure(['success', 'data' => ['name', 'jobTitle', 'department', 'employmentStatus', 'email', 'phone', 'reportingManager', 'avatarColor']]);
    }

    #[Test]
    public function the_employment_status_label_comes_from_the_job_record(): void
    {
        $analyst = $this->employee('Ana', 'Lyst', $this->analystPositionId, $this->unitId);
        $statusId = (int) DB::table('employee_status')->insertGetId(['type' => 'Probationary', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('accountjob')->where('idacct', $analyst->id)->update(['empstat' => $statusId]);

        $this->profile($analyst->id)->assertOk()->assertJsonPath('data.employmentStatus', 'Probationary');
    }

    #[Test]
    public function an_unknown_employee_is_a_404(): void
    {
        $this->profile(987654)
            ->assertStatus(404)
            ->assertExactJson(['success' => false, 'message' => 'Employee profile not found']);
    }
}
